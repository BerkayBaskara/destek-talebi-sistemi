// Kayıt formu: gizli soru türüne göre hazır soru ya da özel soru alanını gösterir.
(function () {
    var type = document.getElementById('question_type');
    var defRow = document.getElementById('default-question-row');
    var cusRow = document.getElementById('custom-question-row');
    function update() {
        var v = type.value;
        defRow.hidden = v !== 'default';
        cusRow.hidden = v !== 'custom';
    }
    type.addEventListener('change', update);
    update();
})();
