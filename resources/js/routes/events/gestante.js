import store from '@/config/store/index';
export default [
    {
        condition: 'programas.gestante.atencion.%',
        callback: async (to, from, next) => {
            const IdAtencion = parseInt(to.params.id)
            await store.dispatch('programas/atencion/getAtencion', IdAtencion)
        },
        fallback: async (to, from, next) => {
            store.dispatch('programas/atencion/resetState')
        }
    }
]
