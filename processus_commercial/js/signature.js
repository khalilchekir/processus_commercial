document.addEventListener('DOMContentLoaded', function () {
    var canvas = document.getElementById('signature-pad');
    var signaturePad = new SignaturePad(canvas);

    document.getElementById('clear-signature').addEventListener('click', function () {
        signaturePad.clear();
    });

    document.querySelector('form').addEventListener('submit', function () {
        document.getElementById('signature').value = signaturePad.toDataURL();
    });
});