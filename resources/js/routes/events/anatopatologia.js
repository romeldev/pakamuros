import store from '@/config/store/index';
export default [
    {
        condition: 'anatopatologia.atencion.%',
        callback: async (to, from, next) => {
            const IdAtencion = parseInt(to.params.id)
            await store.dispatch('anatopatologia/atencion/getAtencion', IdAtencion)
            // next();
        },
        fallback: async (to, from, next) => {
            store.dispatch('anatopatologia/atencion/resetState')
            localStorage.removeItem('IdIterconsultaResponder')
            // next();
        }
    }
]
