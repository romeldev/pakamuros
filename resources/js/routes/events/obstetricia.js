import store from '@/config/store/index';
export default [
    {
        condition: 'obstetricia.atencion.%',
        callback: async (to, from, next) => {
            const IdAtencion = parseInt(to.params.id)
            await store.dispatch('obstetricia/atencion/getAtencion', IdAtencion)
            // next();
        },
        fallback: async (to, from, next) => {
            store.dispatch('obstetricia/atencion/resetState')
            localStorage.removeItem('IdIterconsultaResponder')
            // next();
        }
    }
]
