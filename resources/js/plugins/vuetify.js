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
        options: {
            customProperties: true,
        },
        themes: {
            light: {
                externa: '#FCB32C',
                emergencia: '#C05461',
                hospitalizacion: '#20A187',
                enfermeria: '#19c3d5',
                obstetricia: '#9E1B32',
                anatoPato: '#c39cf5',
                topico: '#d1ae95',
                cqx: '#2CBDB7',
                refcon: '#016F94',
                firma: '#FCB32C',
                // susalud: '#687580',
                susalud: '#546E7A',
            },

        },
    },
})
