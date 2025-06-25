import store from '@/config/store/index';
export default [
    {   
        condition: 'procedimiento.atencion.%',
        callback: async (to, from, next) => {
            const IdAtencion = parseInt(to.params.id)
            await store.dispatch('procedimiento/atencion/getAtencion', IdAtencion)
        },
        fallback: async (to, from, next) => {
            store.dispatch('procedimiento/atencion/resetState')
        }
    }
]
