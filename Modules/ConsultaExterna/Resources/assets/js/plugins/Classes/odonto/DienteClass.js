//CREATE DIETEN CLASS
import CondicionClass from './CondicionClass';
class DienteClass {
    constructor({ id, cuadrante, posicion, cuadrante_text, tipo_oclusal, tipo_raiz, condiciones }) {
        this.id = id;
        this.cuadrante = cuadrante;
        this.posicion = posicion;
        this.cuadrante_text = cuadrante_text;
        this.tipo_oclusal = tipo_oclusal;
        this.tipo_raiz = tipo_raiz;
        let tempCond = new Object();
        Object.keys(condiciones).forEach((key) => {
            tempCond[key] = new CondicionClass(condiciones[key]);
        });
        this.condiciones = tempCond;
    }
}

export default DienteClass;
