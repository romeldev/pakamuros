import store from '@/config/store/index';
export default [
    {
        condition: 'emer.atencion.%',
        callback: async (to, from, next) => {
            const IdAtencion = parseInt(to.params.id)
            await store.dispatch('emergencia/atencion/getAtencion', IdAtencion)
            // next();
        },
        fallback: async (to, from, next) => {
            store.dispatch('emergencia/atencion/resetState')
            // next();
        }
    }
]
