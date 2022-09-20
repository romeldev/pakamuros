class DienteCondicionClass {
    constructor({ clave, especial, group, mixed, text, texto, tiene_estado, value, estado }) {
        this.clave = clave;
        this.especial = especial;
        this.group = group;
        this.mixed = mixed;
        this.text = text;
        this.texto = texto;
        this.tiene_estado = tiene_estado;
        this.value = value;
        this.estado = estado;
    }

    get getClasses() {
        return `${this.clave} ${this.tiene_estado ? (this.estado ? 'svg_blue' : 'svg_red') : ''}`;
    }
}
window.DienteCondicionClass = DienteCondicionClass;
export default DienteCondicionClass;
