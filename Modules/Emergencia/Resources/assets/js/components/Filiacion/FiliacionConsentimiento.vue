<template>
    <v-card outlined>
        <v-simple-table dense class="theme--light.v-data-table ">
            <template v-slot:default>
                <thead>
                    <tr>
                        <th class="text-center" colspan="2">
                            {{ title }}
                            <v-btn :disabled="!$canItem('ConsentimientoDC', 'Agregar')" icon small color="primary" rounded
                                @click="$refs.Consentimiento.open({ Cuenta:atencion.IdCuenta })"
                                >
                                <v-icon left>mdi-file-document-plus-outline</v-icon>
                            </v-btn>
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td style="display: flex; gap: 10px;">
                            <template v-for="(item, index) in items">
                                <div class="btn-container">
                                    <v-btn 
                                        :title="item.TipoConsentimiento.Abreviatura"
                                        icon small
                                        @click="printConsentimiento(item.IdConsentimiento)">
                                        <v-icon :left="!$vuetify.breakpoint.smAndDown">mdi-text-box-check-outline</v-icon>
                                    </v-btn>
                                    <span class="abbreviation">{{ item.TipoConsentimiento.Abreviatura }}</span>
                                </div>
                            </template>
                            
                            <!--BtnConsentimiento class="mr-2" 
                                :Cuenta="atencion.IdCuenta"
                                Title="Docencia"
                                Color="#000000"
                                :IdTipoConsentimiento="1" 
                                /--->
                        </td>
                    </tr>
                </tbody>
            </template>
        </v-simple-table>
        <ConsentimientoForm ref="Consentimiento" @submited="submited" />
    </v-card>
</template>

<script>
import BtnConsentimiento from '@moduleDocencia/components/Consentimiento/BtnConsentimiento.vue'
import ConsentimientoForm from '@moduleDocencia/components/Consentimiento/ConsentimientoForm.vue'
export default {
    props: {
        atencion: { type: Object },
        alta: { type: Object},
    },

    components:{
        BtnConsentimiento,
        ConsentimientoForm
    },

    data() {
        return {
            title: 'CONSENTIMIENTOS',
            apiResource: '/docencia/consentimiento-atencion',

            items: [],
        }
    },

    async created(){  
       await this.getData();
    },

    computed:{

    },

    methods: {
        async getData() {
            try {
                this.loading = true
                const params = {
                    Cuenta: this.atencion.IdCuenta 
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

        submited(data){
            const item = {
                IdConsentimiento : data.item.IdConsentimiento,
                Servicio: data.item.Servicio,
                UsuarioRegistra: data.item.UsuarioRegistra,
                UserAbrev: data.item.UserAbrev,
                TipoConsentimiento: data.item.TipoConsentimiento,
            }
            this.items.push(item)
        },

        printConsentimiento(IdConsentimiento) {
            window.open(`/docencia/consentimiento/print/${IdConsentimiento}`, "_blank");
        },
    }
}
</script>

<style scoped>
.theme--light.v-data-table .v-data-table__wrapper th {
    background: #fff; /* Color de  124A71 fondo oscuro */
    color: rgb(15, 14, 14) !important;
}

/* Estilo para el cuerpo de la tabla (por defecto) */
.custom-table tbody td {
    background: #ffffff; /* Fondo de las celdas del cuerpo */
    color: #333333; /* Color del texto de las celdas */
}

/* Opcional: fondo alternativo para filas pares e impares */
.custom-table tbody tr:nth-child(even) {
    background: #f9f9f9; /* Fondo alternativo para las filas pares */
}

.custom-table tbody tr:nth-child(odd) {
    background: #ffffff; /* Fondo alternativo para las filas impares */
}

.btn-container {
  display: flex;
  align-items: center;
  gap: 4px; /* Espacio entre el botón y el texto */
}

.abbreviation {
  font-size: 12px; /* Ajusta el tamaño si es necesario */
}
</style>
