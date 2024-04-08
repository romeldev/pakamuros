import store from '@/config/store/index';
export default [
    {
        condition: 'cqx.atencion.%',
        callback: async (to, from, next) => {
            const IdAtencion = parseInt(to.params.id)
            await store.dispatch('cqx/atencion/getData', IdAtencion)
            // next();
        },
        fallback: async (to, from, next) => {
            store.dispatch('cqx/atencion/resetState')
            // next();
        }
    }
]
