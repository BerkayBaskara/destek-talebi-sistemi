// Eşzamanlı yazma yük testi (Aşama 3, MySQL): müşteriler aynı anda talep açar.
// Çalıştırma (sunucu ve örnek veri hazırken; veritabanına talep EKLER, sonra `php bin/kur.php` ile sıfırlayın):
//   k6 run -e BASE=http://localhost:8000 -e VUS=50 tests/Load/k6-yazma-testi.js
// Her sanal kullanıcı bir kez giriş yapar, sonra döngüde: yeni talep formu → talep gönder → 0,5 sn bekle.
// Test sonrası veritabanında doğrulanacaklar (docs/test-raporu.md):
//   - açılan talep sayısı = "talep_acildi" sayacı (kayıp ya da çift kayıt yok),
//   - hiçbir personelin aktif talebi kapasitesini aşmıyor (otomatik atama eşzamanlı istekte de doğru).
import http from 'k6/http';
import { check, sleep } from 'k6';
import { Counter } from 'k6/metrics';

const BASE = __ENV.BASE || 'http://localhost:8000';
const VUS = parseInt(__ENV.VUS || '50', 10);
const PASSWORD = __ENV.PASSWORD || 'Destek2026!';
const CUSTOMERS = ['M100001', 'M100002', 'M100003', 'M100004', 'M100005'];
const opened = new Counter('talep_acildi');

export const options = {
  noCookiesReset: true, // oturum turlar arasında korunur (k6 varsayılanı her turda çerezleri siler)
  scenarios: {
    talep_acanlar: {
      executor: 'ramping-vus',
      startVUs: 0,
      stages: [
        { duration: '10s', target: VUS },
        { duration: '40s', target: VUS },
        { duration: '10s', target: 0 },
      ],
      gracefulRampDown: '10s',
    },
  },
  summaryTrendStats: ['avg', 'med', 'p(90)', 'p(95)', 'max'],
  thresholds: {
    'http_req_duration{sayfa:form}': ['max>=0'],
    'http_req_duration{sayfa:talep_post}': ['max>=0'],
  },
};

function csrf(body) {
  const m = body && body.match(/name="_csrf" value="([^"]+)"/);
  return m ? m[1] : '';
}

let loggedIn = false;

export default function () {
  if (!loggedIn) {
    const login = http.get(`${BASE}/giris`, { tags: { sayfa: 'giris' } });
    const no = CUSTOMERS[(__VU - 1) % CUSTOMERS.length];
    const res = http.post(`${BASE}/giris`, { _csrf: csrf(login.body), customer_no: no, password: PASSWORD }, { tags: { sayfa: 'giris_post' } });
    loggedIn = check(res, { 'giriş başarılı': (r) => r.status === 200 && r.url.indexOf('/talepler') !== -1 });
    if (!loggedIn) {
      sleep(1);
      return;
    }
  }

  const form = http.get(`${BASE}/talepler/yeni`, { tags: { sayfa: 'form' } });
  check(form, { 'form 200': (r) => r.status === 200 });

  const res = http.post(`${BASE}/talepler`, {
    _csrf: csrf(form.body),
    category_id: String(2 + (__ITER % 3)),
    priority: String(1 + (__ITER % 4)),
    title: `Yük testi talebi ${__VU}-${__ITER}`,
    description: 'k6 yazma yük testi ile açılan talep.',
  }, { tags: { sayfa: 'talep_post' } });
  const ok = check(res, { 'talep açıldı': (r) => r.status === 200 && r.url.indexOf('/olusturuldu') !== -1 });
  if (ok) {
    opened.add(1);
  }
  sleep(0.5);
}
