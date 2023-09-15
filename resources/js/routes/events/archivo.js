import store from '@/config/store/index';
export default [
    {
        condition: 'archivo.informatizado.%',
        callback: async (to, from, next) => {
            const IdAtencion = parseInt(to.params.id)
            await store.dispatch('archivo/atencion/getAtencion', IdAtencion)
            // next();
        },
        fallback: async (to, from, next) => {
            store.dispatch('archivo/atencion/resetState')
            // next();
        }
    }
]
