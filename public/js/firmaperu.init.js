var jqFirmaPeru = jQuery.noConflict(true);
function signatureInit() {
    alert('PROCESO INICIADO');
}
function signatureOk() {
    alert('DOCUMENTO FIRMADO');
}
function signatureCancel() {
    alert('OPERACIÓN CANCELADA');
}

function sendParam(param, port="48596") {
    startSignature (port, param);
}