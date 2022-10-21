//import all vue components
/*import ApaOrtoFijo from "./ApaOrtoFijo.vue";
import ApaOrtoRem from "./ApaOrtoRem.vue";
import Corona from "./Corona.vue";
import Diastema from "./Diastema.vue";
import Edentulo from "./Edentulo.vue";
import EspigoMunon from "./EspigoMunon.vue";
import Fusion from "./Fusion.vue";
import Geminacion from "./Geminacion.vue";
import PiezaAusente from "./PiezaAusente.vue";*/

let components = new Object();
const files = require.context('./', true, /\.vue$/i)
files.keys().forEach((key) => {
    components[key.replace(/(\.\/|\.vue)/g, '')] = files(key).default
})

export default components

/*
export default {
    Corona,
    Diastema,
    Fusion,
    PiezaAusente,
    ApaOrtoFijo,
    ApaOrtoRem,
    EspigoMunon,
    Edentulo,
    Geminacion
}
*/
