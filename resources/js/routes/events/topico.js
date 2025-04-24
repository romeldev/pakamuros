import store from '@/config/store/index';
export default [
    {
        condition: 'topico.atencion.%',
        callback: async (to, from, next) => {
            const IdAtencion = parseInt(to.params.id)
            await store.dispatch('topico/atencion/getAtencion', IdAtencion)
            // next();
        },
        fallback: async (to, from, next) => {
            store.dispatch('topico/atencion/resetState')
            localStorage.removeItem('IdIterconsultaResponder')
            // next();
        }
    }
]
