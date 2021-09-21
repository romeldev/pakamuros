export default class Cama {
    _IdCama = null;
    _Codigo = null;
    _IdServicioPropietario = null;
    _IdServicioUbicacionActual = null;
    _IdTiposCama = null;
    _IdCondicionOcupacion = null;
    _IdEstadoCama = null;
    _IdPaciente = null;
    _CodigoFisico = null;
    _EsVirtual = null;

    constructor() {

    }


    get IdCama() {
        return this._IdCama;
    }

    set IdCama(value) {
        this._IdCama = value;
    }

    get Codigo() {
        return this._Codigo;
    }

    set Codigo(value) {
        this._Codigo = value;
    }

    get IdServicioPropietario() {
        return this._IdServicioPropietario;
    }

    set IdServicioPropietario(value) {
        this._IdServicioPropietario = value;
    }

    get IdServicioUbicacionActual() {
        return this._IdServicioUbicacionActual;
    }

    set IdServicioUbicacionActual(value) {
        this._IdServicioUbicacionActual = value;
    }

    get IdTiposCama() {
        return this._IdTiposCama;
    }

    set IdTiposCama(value) {
        this._IdTiposCama = value;
    }

    get IdCondicionOcupacion() {
        return this._IdCondicionOcupacion;
    }

    set IdCondicionOcupacion(value) {
        this._IdCondicionOcupacion = value;
    }

    get IdEstadoCama() {
        return this._IdEstadoCama;
    }

    set IdEstadoCama(value) {
        this._IdEstadoCama = value;
    }

    get IdPaciente() {
        return this._IdPaciente;
    }

    set IdPaciente(value) {
        this._IdPaciente = value;
    }

    get CodigoFisico() {
        return this._CodigoFisico;
    }

    set CodigoFisico(value) {
        this._CodigoFisico = value;
    }

    get EsVirtual() {
        return this._EsVirtual;
    }

    set EsVirtual(value) {
        this._EsVirtual = value;
    }
}
