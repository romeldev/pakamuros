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
                externa: '#FCB32C',
                emergencia: '#C05461',
                hospitalizacion: '#20A187',
                // enfermeria: '#F5A8C4',
                enfermeria: '#19c3d5',
                anatoPato: '#c39cf5',
                cqx: '#2CBDB7',
                refcon: '#016F94',
                firma: '#FCB32C',
                // renhice: '#009CDE',
                // renhice: '#00D1D6',
                // renhice: '#03A9F4',
                renhice: '#005996',
            },
            options: {
                customProperties: true,
            },
        },
    },
})
