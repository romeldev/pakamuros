import store from '@/config/store/index';
export default [
    {
        condition: 'rehabilitacion.atencion.%',
        callback: async (to, from, next) => {
            const IdAtencion = parseInt(to.params.id)
            await store.dispatch('rehabilitacion/atencion/getAtencion', IdAtencion)
            // next();
        },
        fallback: async (to, from, next) => {
            store.dispatch('rehabilitacion/atencion/resetState')
            localStorage.removeItem('IdIterconsultaResponder')
            // next();
        }
    }
]
