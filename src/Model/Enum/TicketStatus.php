<?php

declare(strict_types=1);

namespace App\Model\Enum;

use App\Model\State\CancelledState;
use App\Model\State\ClosedState;
use App\Model\State\InReviewState;
use App\Model\State\PendingState;
use App\Model\State\ResolvedState;
use App\Model\State\TakenState;
use App\Model\State\TicketState;

/**
<<<<<<< HEAD
 * Talep durumları (SRS akışı). Ödev yönergesindeki kartta kullanılan kısa adlar shortLabel() ile eşlenir:
=======
 * Talep durumları (SRS akışı). Hocanın kartındaki adlar hocaLabel() ile eşlenir:
>>>>>>> origin/main
 * Bekleniyor → Açık, Alındı/İnceleniyor → İşlemde, Çözüldü → Çözüldü, Kapalı → Kapalı.
 */
enum TicketStatus: string
{
    case Pending = 'pending';
    case Taken = 'taken';
    case InReview = 'in_review';
    case Resolved = 'resolved';
    case Closed = 'closed';
    case Cancelled = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Beklemede',
            self::Taken => 'Atandı',
            self::InReview => 'İnceleniyor',
            self::Resolved => 'Çözüldü',
            self::Closed => 'Tamamlandı',
            self::Cancelled => 'İptal Edildi',
        };
    }

<<<<<<< HEAD
    public function shortLabel(): string
=======
    public function hocaLabel(): string
>>>>>>> origin/main
    {
        return match ($this) {
            self::Pending => 'Açık',
            self::Taken, self::InReview => 'İşlemde',
            self::Resolved => 'Çözüldü',
            self::Closed, self::Cancelled => 'Kapalı',
        };
    }

    /** Son durumlar: hiçbir geçişe izin vermez. */
    public function isFinal(): bool
    {
        return $this === self::Closed || $this === self::Cancelled;
    }

    /** Bu durumun kurallarını taşıyan State nesnesi. */
    public function state(): TicketState
    {
        return match ($this) {
            self::Pending => new PendingState(),
            self::Taken => new TakenState(),
            self::InReview => new InReviewState(),
            self::Resolved => new ResolvedState(),
            self::Closed => new ClosedState(),
            self::Cancelled => new CancelledState(),
        };
    }
}
