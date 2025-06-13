<template>
    <div>
        <!-- <SSOPList @click:crud="$refs.formRef?.openForm($event)" ref="listRef" /> -->
        <SSOPList @click:crud="handleCrudClick" ref="listRef" />
        <SSOPForm ref="formRef"  @submited="$refs.listRef?.getData()" />
        <ProgramacionSSOPForm ref="programacionRef" @submited="$refs.listRef?.getData()" />
        <MotivoDenegar ref="motivoDenegarRef" @submited="$refs.listRef?.getData()" />
        <CheckForm ref="CheckFormRef" :itemsSinSeccion="itemsSinSeccion" :itemsConSeccion="itemsConSeccion" @submited="$refs.listRef?.getData()" />
    </div>
</template>

<script>
import SSOPList from "@moduleCQX/components/SSOP/SSOPList.vue"
import SSOPForm from "@moduleCQX/components/SSOP/SSOPForm.vue"
import ProgramacionSSOPForm from "@moduleCQX/components/SSOP/ProgramacionSSOPForm.vue"
import MotivoDenegar from "@moduleCQX/components/SSOP/MotivoDenegar.vue"
import CheckForm from "@moduleCQX/components/SSOP/CheckForm.vue"
export default {


    data: () => ({

        checklist: null,
        itemsSinSeccion: [],
        itemsConSeccion: {},
    }),

    components: {
        SSOPList,
        SSOPForm,
        ProgramacionSSOPForm,
        MotivoDenegar,
        CheckForm
    },
    methods: {
        async  handleCrudClick(event) {
            const { action, item } = event;
           // console.log('Evento recibido:', event);

            if (action === 'programar') {
                // Si la acción es programar, abrir el formulario de programación
                this.$refs.programacionRef?.open({ action: 'create', item: item });
            } else if (action === 'denegar') {
                // Si la acción es denegar, abrir el formulario de motivo de denegación
                this.$refs.motivoDenegarRef?.open({ action: 'denegar', item: item });  // Cambiado a 'denegar'
            } else if (action === 'check-form') {
                await this.obtenerCheckList(); // Aquí correcto ✅
                this.$refs.CheckFormRef?.open({ action: 'check-form', item: item });  // Cambiado a 'denegar'

            }
            else {
                // Si no es ninguna de las anteriores, abrir el formulario estándar
                this.$refs.formRef?.openForm({ action: action, item: item });
            }
        },
        async obtenerCheckList() {
            try {
                this.loading = true
                let apiResource = "/cqx/checklist"
                let Tipo = 'historias-clinicas'
                const { data } = await axios.get(`${apiResource}/${Tipo}`)
                this.checklist = data
 
                this.itemsSinSeccion = this.checklist.Items.filter(item => item.IdSeccion === null);
                this.itemsConSeccion = {};


 
                this.checklist.Items.filter(item => item.IdSeccion !== null)
                    .forEach(item => {
                        if (!this.itemsConSeccion[item.IdSeccion]) {
                            this.itemsConSeccion[item.IdSeccion] = [];
                        }
                        this.itemsConSeccion[item.IdSeccion].push(item);
                    });
              


            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'Error al obtener datos del Chequeo Pre SOP')
                return null
            } finally {
                this.loading = false
            }
        }

    }
}
</script>

<style></style>
