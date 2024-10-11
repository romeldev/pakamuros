import store from '@/config/store/index';
export default [
    {
        condition: 'enfermeria.atencion.%',
        callback: async (to, from, next) => {
            const IdAtencion = parseInt(to.params.id)
            await store.dispatch('enfermeria/atencion/getAtencion', IdAtencion)
            // next();
        },
        fallback: async (to, from, next) => {
            store.dispatch('enfermeria/atencion/resetState')
            localStorage.removeItem('IdIterconsultaResponder')
            // next();
        }
    },
    {
        condition: 'enfermeria.kardex.%',
        callback: async (to, from, next) => {
            await store.dispatch('enfermeria/kardex/getRegistro', parseInt(to.params.id))
            next();
        },
        fallback: async (to, from, next) => {
            store.dispatch('enfermeria/kardex/resetState')
        }
    },
]
