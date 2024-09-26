import store from '@/config/store/index';
export default [
    {
        condition: 'epi.diabetes.%',
        callback: async (to, from, next) => {
            const IdAtencion = parseInt(to.params.id)
            await store.dispatch('epidemio/diabetes/getRegistro', IdAtencion)
        },
        fallback: async (to, from, next) => {
            store.dispatch('epidemio/diabetes/resetState')
        }
    }
]
