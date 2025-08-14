import store from '@/config/store/index';
export default [
    {
        condition: 'imagenologia.programacion.%',
        callback: async (to, from, next) => {
            const IdAtencion = parseInt(to.params.id)
            await store.dispatch('imagenologia/atencion/getAtencion', IdAtencion)
        },
        fallback: async (to, from, next) => {
            store.dispatch('imagenologia/atencion/resetState')
        }
    }
]
