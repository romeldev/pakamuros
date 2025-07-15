import store from '@/config/store/index';
export default [
    {   
        condition: 'procedimiento.orden.%',
        callback: async (to, from, next) => {
            const IdOrden = parseInt(to.params.id)
            await store.dispatch('procedimiento/orden/getAtencion', IdOrden)
        },
        fallback: async (to, from, next) => {
            store.dispatch('procedimiento/orden/resetState')
        }
    }
]
