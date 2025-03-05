<template>
    <div><!-- :disabled="!$canItem('ConsentimientoDC', 'Agregar')" -->
        <div v-if="items.length == 0">
            <v-btn 
                :title="Title"
                icon small
                :color="Color" 
                @click="$refs.Consentimiento.open({ Cuenta, IdTipoConsentimiento})">
                <v-icon :left="!$vuetify.breakpoint.smAndDown">mdi-text-box-check-outline</v-icon>
            </v-btn>
            {{ Title }}
        </div>
        
        <v-menu bottom offset-y v-else>
            <template v-slot:activator="{ on, attrs }">
                <v-btn icon small
                    :title="Title"
                    :color="Color" 
                    v-bind="attrs"
                    v-on="on">
                        <v-icon :left="!$vuetify.breakpoint.smAndDown">mdi-text-box-check-outline</v-icon>
                </v-btn>
                {{ Title }}
            </template>
            <v-list dense class="p-0">
                <v-list-item
                    v-for="(item, index) in items"
                    :key="index"
                    @click="printConsentimiento(item.IdConsentimiento)"
                >
                    <v-list-item-title>
                        {{ item.Servicio }} - {{ item.UserAbrev }}
                    </v-list-item-title>
                </v-list-item>
                <v-list-item
                    :disabled="!$canItem('ConsentimientoDC', 'Agregar')"
                    @click="$refs.Consentimiento.open({ Cuenta, IdTipoConsentimiento})"
                >
                    <v-list-item-title>
                        <v-icon>mdi-content-save-plus-outline</v-icon> Registrar
                    </v-list-item-title>
                </v-list-item>
                
            </v-list>
        </v-menu>
        <ConsentimientoForm ref="Consentimiento" @submited="submited" />
    </div>
</template>

<script>
import ConsentimientoForm from '@moduleDocencia/components/Consentimiento/ConsentimientoForm.vue'
export default {
    props: {
        Cuenta: { type: Number },
        Color: { type: String, default: '#f0f8ff'},
        Title: { type: String, default:'' },
        IdTipoConsentimiento: { type:Number},
    },

    components:{
        ConsentimientoForm
    },

    data() {
        return {
            apiResource: '/docencia/consentimiento-atencion',

            items: [],
        }
    },

    async mounted(){
        await this.getData()
    },

    computed: {

    },
    methods: {
        async getData() {
            try {
                this.loading = true
                const params = {
                    Cuenta: this.Cuenta 
                }
                const {data} = await axios.get(`${this.apiResource}`, {params})
                this.items = data.data
                
            } catch (error) {
                console.log(error)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        printConsentimiento(IdConsentimiento) {
            window.open(`/docencia/consentimiento/print/${IdConsentimiento}`, "_blank");
        },

        submited(data){
            const item = {
                IdConsentimiento : data.item.IdConsentimiento,
                Servicio: data.item.Servicio,
                UsuarioRegistra: data.item.UsuarioRegistra,
                UserAbrev: data.item.UserAbrev
            }
            this.items.push(item)
        }
    }

    
}
</script>
<style scoped>
    /*.custom-btn.theme--light {
        background-color: unset;
    }*/
</style>
