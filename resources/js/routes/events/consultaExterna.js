import store from '@/config/store/index';
export default [
    {
        condition: 'externa.atencion.%',
        callback: async (to, from, next) => {
            const IdAtencion = parseInt(to.params.id)
            await store.dispatch('externa/atencion/getAtencion', IdAtencion)
            // next();
        },
        fallback: async (to, from, next) => {
            store.dispatch('externa/atencion/resetState')
            // next();
        }
    }
]
