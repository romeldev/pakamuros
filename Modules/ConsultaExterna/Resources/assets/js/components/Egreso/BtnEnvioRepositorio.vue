<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <label class="mb-0">
                <v-icon left>mdi-database</v-icon>
                <span class="font-weight-bold">REPOSITORIO</span>

                <span v-if="!!FhirSync.res_id" class="text-caption">(Bundle: {{ FhirSync.res_id }})</span>
            </label>
            <v-spacer></v-spacer>
            
            <FhirSyncStatus v-if="!!FhirSync.id" :text="FhirSync.status"></FhirSyncStatus>

            <v-btn
                color="repositorio"
                title="Enviar al repositorio"
                @click="openConsentimientoEHCR"
                :loading="saving"
                v-if="!FhirSync.id"
                small dark
            >
                <v-icon left>mdi-email-arrow-right</v-icon>
                Enviar
            </v-btn>
        </v-card-subtitle>
        <ConsentimientoEHCR ref="ConsentimientoEHCR" @response="handleConsentimientoEHCR" />
    </v-card>
</template>

<script>
import ConsentimientoEHCR from '@moduleRepositorio/components/Consentimiento/ConsentimientoEHCR.vue'
import FhirSyncStatus from '@moduleRepositorio/components/FhirSync/FhirSyncStatus.vue'


export default {
    props: {
        IdAtencion: {
            type: Number,
            required: true,
        },
        FhirSync: {
            type: Object,
            default: () => ({}),
        },
    },
    components: {
        ConsentimientoEHCR,
        FhirSyncStatus,
    },

    data() {
        return {
            saving: false,
        }
    },

    methods: {
        openConsentimientoEHCR() {
            this.$refs.ConsentimientoEHCR.open({
                IdAtencion: this.IdAtencion,
            })
        },

        handleConsentimientoEHCR(result) {
            if(result === 'SI') {
                this.onSend()
            }
        },

        async onSend() {
            try {
                this.saving = true;
                const { data } = await axios.post('/repositorio/send', {
                    IdAtencion: this.IdAtencion,
                });
                this.$store.commit('externa/atencion/SET_EGRESO_SYNC_FHIR', data.data)
                this.$toast('info', 'Envio registrado.')
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false;
            }
        }
    },
}
</script>