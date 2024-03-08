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
        let tempCond = new Map();
        condiciones.forEach((elem) => {
            if (elem.no_seccion) {
                tempCond.set(elem.condicion_clave, new CondicionClass(elem));
            } else {
                tempCond.set(elem.seccion_clave, new CondicionClass(elem));
            }
        });
        this.condiciones = tempCond;
    }

    get getCondicionesArray() {
        let array = [];
        this.condiciones.forEach((cond) => {
            array.push(cond);
        });
        return array;
    }

    get getComponentName() {
        let cuadrante = this.cuadrante_text
            .replace("_infante", "");
        switch (cuadrante) {
            case "sup_izq":
                return "DienteSupIzq";
            case "inf_der":
                return "DienteInfDer";
            case "inf_izq":
                return "DienteInfIzq";
            default:
                return "DienteSupDer";
        }
    }

    get getTransformSvg() {
        let cuadrante = this.cuadrante_text
            .replace("_infante", "");
        switch (cuadrante) {
            case "sup_izq":
                return "scale(-1,1)";
            case "inf_der":
                return "scale(1,-1)";
            case "inf_izq":
                return "scale(-1,-1)";
            default:
                return "";
        }
    }

    get getCondText() {
        let text = [];
        this.condiciones.forEach((cond) => {
            text.push(cond.texto);
        });
        //REMOVE DUPLICATES
        text = [...new Set(text)];
        return text.join(" ");
    }

    get getClassText() {
        let default_text = "red--text";
        this.condiciones.forEach((cond) => {
            if (cond.getTextoClass) {
                default_text = cond.getTextoClass;
            }
        });
        return default_text;
    }
}

// window.DienteClass = DienteClass;
export default DienteClass;
