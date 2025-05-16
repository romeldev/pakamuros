import store from '@/config/store/index';
export default [
    {
            condition: 'img.atencion.%',
            callback: async (to, from, next) => {
                const IdAtencion = parseInt(to.params.id)
                await store.dispatch('imagenologia/atencion/getAtencion', IdAtencion)
                await store.dispatch('imagenologia/atencion/getLabs')
            },
            fallback: async (to, from, next) => {
                store.dispatch('imagenologia/atencion/resetState')
            }
    }
]
