class DienteCondicionClass {
    constructor({ dienteCondicion_id, seccion_id, condicion_id, condicion_clave, seccion_clave, seccion_nombre, texto_class, no_seccion, especial, group, mixed, text, texto, tiene_estado, value, estado }) {
        this.dienteCondicion_id = dienteCondicion_id;
        this.seccion_id = seccion_id;
        this.condicion_id = condicion_id || value;
        this.no_seccion = no_seccion;
        this.condicion_clave = condicion_clave;
        this.seccion_clave = seccion_clave;
        this.seccion_nombre = seccion_nombre;
        this.texto_class = texto_class;
        this.especial = especial;
        this.group = group;
        this.mixed = mixed;
        this.text = text;
        this.texto = texto;
        this.tiene_estado = tiene_estado;
        this.estado = estado;
    }

    get getClasses() {
        let condicion_clave = this.condicion_clave.replace(/_/g, '-');
        condicion_clave = 'svg-' + condicion_clave;
        return `${condicion_clave} ${this.tiene_estado ? (this.estado ? 'svg-blue' : 'svg-red') : ''}`;
    }

    get getTextoClass() {
        return this.texto_class ?? (this.tiene_estado ? (this.estado ? 'blue--text' : 'red--text') : null);
    }
}
// window.DienteCondicionClass = DienteCondicionClass;
export default DienteCondicionClass;
