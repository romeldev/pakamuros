<template>
    <div>
        <!-- <SSOPList @click:crud="$refs.formRef?.openForm($event)" ref="listRef" /> -->
        <SSOPList @click:crud="handleCrudClick" ref="listRef" />
        <SSOPForm ref="formRef" @submited="$refs.listRef?.getData()" />
        <ProgramacionSSOPForm ref="programacionRef" @submited="$refs.listRef?.getData()" />
        <MotivoDenegar ref="motivoDenegarRef" @save="$refs.listRef?.getData()" />
    </div>
</template>

<script>
import SSOPList from "@moduleCQX/components/SSOP/SSOPList.vue"
import SSOPForm from "@moduleCQX/components/SSOP/SSOPForm.vue"
import ProgramacionSSOPForm from "@moduleCQX/components/SSOP/ProgramacionSSOPForm.vue"
import MotivoDenegar from "@moduleCQX/components/SSOP/MotivoDenegar.vue"
export default {
    components: {
        SSOPList,
        SSOPForm,
        ProgramacionSSOPForm,
        MotivoDenegar
    },
    methods:{
        // handleCrudClick(event){
        //     const {action,item}=event;
        //     console.log('eventf',event)

        //     if(action==='programar'){

               
        //          this.$refs.programacionRef?.open({ action: 'create', item: item })


        //     }else{
               
        //         this.$refs.formRef?.openForm(item) 

        //     }
        // }
        handleCrudClick(event) {
            const { action, item } = event;
            console.log('Evento recibido:', event);

            if (action === 'programar') {
                // Si la acción es programar, abrir el formulario de programación
                this.$refs.programacionRef?.open({ action: 'create', item: item });
            } else if (action === 'denegar') {
                // Si la acción es denegar, abrir el formulario de motivo de denegación
                this.$refs.motivoDenegarRef?.open({ action: 'denegar', item: item });  // Cambiado a 'denegar'
            } else {
                // Si no es ninguna de las anteriores, abrir el formulario estándar
                this.$refs.formRef?.openForm(item);
            }
        }
        
    }
}
</script>

<style></style>
