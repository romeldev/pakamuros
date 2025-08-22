import Vue from 'vue';
import Vuetify from 'vuetify';
import '@mdi/font/css/materialdesignicons.css'
// import 'vuetify/dist/vuetify.css'
import './customVuetify.css'


Vue.use(Vuetify)

// Translation provided by Vuetify (javascript)
import es from 'vuetify/es5/locale/es'

export default new Vuetify({
    icons: {
        iconfont: 'mdi' || 'fa', // default - only for display purposes
    },
    lang: {
        locales: { es },
        current: 'es',
    },

    theme: {
        themes: {
            light: {
               // externa: '#FCB32C',
                externa: '#b87a15',
               // emergencia: '#C05461',
                emergencia: '#a63c4d',
                hospitalizacion: '#20A187',
                // enfermeria: '#F5A8C4',
                //enfermeria: '#19c3d5',
                enfermeria: '#159fb2',
               // obstetricia: '#9E1B32',
                obstetricia: '#800020',
               // anatoPato: '#c39cf5',
                anatoPato: '#4b0082',
               // topico: '#d1ae95',
                topico: '#c06000',
                rehabilitacion: '#4682b4',
                cqx: '#2CBDB7',
                quirurgico: '#006400',
                // refcon: '#69C2E9',
                // refcon: '#3C6B8E',
                refcon: '#016F94',
                firma: '#FCB32C',
            },
            options: {
                customProperties: true,
            },
        },
    },
})
