import CondicionClass from "./CondicionClass";
import DienteClass from "./DienteClass";

export function updateDiente(odontograma, diente) {
    let cuadrante = diente.cuadrante_text
        .replace("_der", "")
        .replace("_izq", "");
    let index = odontograma[cuadrante].findIndex(
        (item) => item.id == diente.id
    );
    odontograma[cuadrante][index].condiciones = diente.condiciones;
    return odontograma;
}

export function updateDientes(odontograma, dientes) {
    odontograma = Object.assign({}, odontograma);
    dientes.forEach((diente) => {
        let cuadrante = diente.cuadrante_text
            .replace("_der", "")
            .replace("_izq", "");
        let index = odontograma[cuadrante].findIndex(
            (item) => item.id == diente.id
        );
        odontograma[cuadrante][index].condiciones = diente.condiciones;
    });
    return odontograma;
}

export function rmCondNoEspeciales(condiciones, condicion) {
    if (condicion.especial) {
        condiciones.forEach((value, key) => {
            if (!value.mixed) {
                condiciones.delete(key);
            }
        });
    }
    return condiciones;
}

export function rmCond(condiciones, seccion) {
    condiciones.delete(seccion);
    return condiciones;
}

export function insertConditionDiente(condiciones, condicion, seccion) {
    condicion = new CondicionClass(condicion);
    if (condicion.no_seccion) {
        seccion = condicion.condicion_clave;
        condicion.seccion_clave = null;
    }
    let tieneSpecial = false;
    condiciones.forEach((value, key) => {
        if (value.especial) {
            tieneSpecial = true;
        }
    });
    if (!tieneSpecial || condicion.especial || condicion.mixed) {
        if (!condiciones.has(seccion)) {
            rmCondNoEspeciales(condiciones, condicion);
            condiciones.set(seccion, condicion);
        } else {
            if (condicion.id === condiciones.get(seccion).id) {
                rmCond(condiciones, seccion);
            } else {
                rmCond(condiciones, seccion);
                rmCondNoEspeciales(condiciones, condicion);
                condiciones.set(seccion, condicion);
            }
        }
        //asign new map
        return condiciones;
    }
}

export function processOdontograma(value) {
    let odonto = new Object();
    Object.keys(value).forEach(function (key) {
        odonto[key] = value[key].map((diente) => new DienteClass(diente))
    });
    return odonto;
}

export function exportDientes(dientes) {
    return dientes.map((diente) => {
        diente.condicionesExport = Array.from(diente.condiciones.values());
        return diente;
    });
}

export function processDientesRaw(dientes) {
    return dientes.map((diente) => new DienteClass(diente))
}

// export function* processOdontograma(value) {
//     let odonto = new Object();
//     Object.keys(value).forEach(function (key) {
//         odonto[key] = value[key].map((diente) => new DienteClass(diente))
//     });
//     console.log(odonto);
//     return odonto;
// }
/* processOdontograma(odontograma).next().value */
