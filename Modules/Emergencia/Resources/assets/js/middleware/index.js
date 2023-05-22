import store from '@/config/store/index';


export default [
    // function loadAtencion(to, from, next) {
    //     console.log('load atencion');
    //     next();
    // },

    async function loadEvolucion (to, from, next) {
        
        store.state.config.navigationLoading = true

        if(to.name==null) {
            next();
        }else {
            if(to.name.includes('emer.atencion.evolucion.')){
                const IdAtencion = parseInt(to.params.id)
                const IdEvolucion = parseInt(to.params.IdEvolucion)
                // console.log('load evolucion', IdEvolucion)

                store.state.config.navigationIdEvolucion = IdEvolucion

                if( IdEvolucion==0) {
                    await store.dispatch('emergencia/evo/resetState')

                    store.state.config.navigationLoading = false
                    next()
                }else {
                    const evo = await store.dispatch('emergencia/evo/getEvolucion', {IdEvolucion, IdAtencion})
                    if(evo.IdEvolucion!=IdEvolucion) {
                        await store.dispatch('emergencia/evo/resetState')
                        const newEvo = await store.dispatch('emergencia/evo/getEvolucion', {IdEvolucion, IdAtencion})
                    }

                    store.state.config.navigationLoading = false
                    next();
                }
            }else {
                await store.dispatch('emergencia/evo/resetState')

                store.state.config.navigationLoading = false
                store.state.config.navigationIdEvolucion = null
                next();
            }
        }
    },

]
