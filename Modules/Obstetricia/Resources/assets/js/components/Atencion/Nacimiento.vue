<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
    >
        <v-card>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text>
                <v-tabs v-model="tab" fixed-tabs active-class="active-tab">
                  <v-tab class="rounded-tab-top">Registro</v-tab>
                  <v-tab class="rounded-tab-top" v-if="condicionMuerto">Diagnósticos de muerte fetal</v-tab>
              </v-tabs>
              <v-tabs-items v-model="tab">
                <v-tab-item>
                <v-row class="pt-3">
                    <v-col cols="12" md="3">
                        <v-select
                            :items="meta.TipoCondicionRN"
                            v-model="form.IdCondicionRN"
                            label="Condición"
                            dense outlined
                            :error="form.errors.has('IdCondicionRN')"
                            :error-messages="form.errors.get('IdCondicionRN')"
                            hide-details="auto"
                            :loading="loadingMeta"
                        ></v-select>
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-select
                            :items="meta.TiposSexo"
                            v-model="form.IdTipoSexo"
                            label="Sexo"
                            dense outlined
                            :error="form.errors.has('IdTipoSexo')"
                            :error-messages="form.errors.get('IdTipoSexo')"
                            hide-details="auto"
                        ></v-select>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field
                            v-model="form.Peso"
                            label="Peso (gr.)"
                            dense outlined
                            :error="form.errors.has('Peso')"
                            :error-messages="form.errors.get('Peso')"
                            hide-details="auto"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field
                            v-model="form.Talla"
                            label="Talla (cm.)"
                            dense outlined
                            :error="form.errors.has('Talla')"
                            :error-messages="form.errors.get('Talla')"
                            hide-details="auto"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field
                            v-model="form.EdadSemanas"
                            label="Edad (sem.)"
                            dense outlined
                            :error="form.errors.has('EdadSemanas')"
                            :error-messages="form.errors.get('EdadSemanas')"
                            hide-details="auto"
                        ></v-text-field>
                    </v-col>
                    <!-- Fecha -->
                    <v-col cols="12" md="4">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha Nac."
                            v-model="form.FechaNacimiento"
                            hide-details="auto"
                            :error="form.errors.has('FechaNacimiento')"
                            :error-messages="form.errors.get('FechaNacimiento')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field dense outlined
                            label="Apgar 1"
                            v-model="form.apgar_1"
                            hide-details="auto"
                            :error="form.errors.has('apgar_1')"
                            :error-messages="form.errors.get('apgar_1')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field dense outlined
                            label="Apgar 5"
                            v-model="form.apgar_5"
                            hide-details="auto"
                            :error="form.errors.has('apgar_5')"
                            :error-messages="form.errors.get('apgar_5')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field dense outlined
                            label="N° Orden en Parto"
                            v-model="form.NroOrdenHijoEnParto"
                            hide-details="auto"
                            :error="form.errors.has('NroOrdenHijoEnParto')"
                            :error-messages="form.errors.get('NroOrdenHijoEnParto')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field dense outlined
                            label="N° Hijo"
                            v-model="form.NroOrdenHijo"
                            hide-details="auto"
                            :error="form.errors.has('NroOrdenHijo')"
                            :error-messages="form.errors.get('NroOrdenHijo')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" md="4">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha Clamplaje"
                            v-model="form.ClamplajeFecha"
                            hide-details="auto"
                            :error="form.errors.has('ClamplajeFecha')"
                            :error-messages="form.errors.get('ClamplajeFecha')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-select
                            :items="meta.TiposDocIdentidad"
                            v-model="form.IdDocIndentidad"
                            label="Tipo Doc."
                            dense outlined
                            :error="form.errors.has('IdDocIndentidad')"
                            :error-messages="form.errors.get('IdDocIndentidad')"
                            hide-details="auto"
                        ></v-select>
                    </v-col>
                    <v-col cols="12" md="3">
                        <v-text-field dense outlined
                            label="Nro Documento"
                            v-model="form.docIdentidad"
                            hide-details="auto"
                            :error="form.errors.has('docIdentidad')"
                            :error-messages="form.errors.get('docIdentidad')"
                        ></v-text-field>
                    </v-col>
                    
                    <v-col cols="12" md="2">
                        <div class="d-flex justify-space-between">
                            <v-btn color="primary" @click="onSubmit()" :loading="saving" class="mr-1" :disabled="action =='show' || tieneAlta">
                                <v-icon v-if="action=='create'" >mdi-plus</v-icon>
                                <v-icon v-if="action=='edit'" >mdi-pencil</v-icon>
                            </v-btn>
                            <v-btn tile color="success" >
                                <v-icon left @click="clear()"> mdi-eraser</v-icon>
                            </v-btn>
                        </div>
                        
                    </v-col>
                    <v-col>
                        <v-data-table dense
                            :headers="headers"
                            :items="items"
                            :loading="loading"
                            hide-default-footer
                            disable-pagination
                            disable-filtering
                            disable-sort
                        >
                        <template v-slot:[`item.FechaNacimiento`]="{ item }">
                            {{ $moment(item.FechaNacimiento).format("DD/MM/YYYY H:mm") }}
                        </template>
                        <template v-slot:[`item.ClamplajeFecha`]="{ item }">
                            {{ $moment(item.ClamplajeFecha).format("DD/MM/YYYY H:mm") }}
                        </template>
                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small v-bind="attrs" v-on="on">
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list dense>
                                    <v-list-item @click="clickCrud('show', item)">
                                        <v-list-item-title>Ver</v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item)" v-if="!tieneAlta">
                                        <v-list-item-title>Editar</v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item)" v-if="!tieneAlta">
                                        <v-list-item-title class="error--text">Eliminar</v-list-item-title>
                                    </v-list-item>
                                </v-list>
                            </v-menu>
                        </template>
                        </v-data-table>
                    </v-col>
                    
                    
                </v-row>
                </v-tab-item>
                <v-tab-item v-if="condicionMuerto">
                    <v-row class="px-2 py-4">
                        <v-col cols="12">
                        <DiagnosticosMuerteFetal
                            ref="Diagnosticos"
                            :form="form"
                            formKey="Diagnosticos"
                            :readonly="action == 'show' || tieneAlta"
                        />
                        <error-message :message="form.errors.get('Diagnosticos')" class="ml-2 mt-1"></error-message>
                    </v-col>
                    </v-row>
                </v-tab-item>
                </v-tabs-items>
            </v-card-text>

            <!--v-card-actions>
                <v-btn color="primary" @click="onSubmit()" :loading="saving" block text>
                    <v-icon left>mdi-content-save</v-icon>
                    Registrar
                </v-btn>
            </v-card-actions-->
        </v-card>
    </v-dialog>
</template>

<script>
import SelectDx from '@moduleCommon/components/Select/SelectDx.vue'
import DiagnosticosMuerteFetal from './DiagnosticosMuerteFetal.vue'

export default {
    components:{
        SelectDx,
        DiagnosticosMuerteFetal
    },

    data() {
        return {
            icon: 'mdi-human-child',
            title: 'NACIMIENTOS',
            apiResource: "/enfermeria/nacimiento",
            dialog: false,
            saving: false,
            form: new Form({
                IdNacimiento: null,
                FechaNacimiento: null,
                IdAtencion: null,
                Talla: null,
                Peso: null,
                IdTipoSexo: null,
                IdCondicionRN: null,
                apgar_1: null,
                apgar_5: null,
                ClamplajeFecha: null,
                NroOrdenHijoEnParto: null,
                NroOrdenHijo: null,
                docIdentidad: null,
                IdDocIdentidad: null,
                EdadSemanas: null,
                Diagnosticos: [],
            }),
            

            meta:{
                TipoCondicionRN: [],
                TiposSexo: [],
                TiposDocIdentidad: []
            },

            headers: [
                { text: 'Fecha Nac.', value: 'FechaNacimiento', width: '100' },
                { text: 'Edad', value: 'EdadSemanas', align: 'center', width: '100' },
                { text: 'Talla (cm.)', value: 'Talla' },
                { text: 'Peso (gr.)', value: 'Peso', width: '100' },
                { text: 'Condición', value: 'Condicion.Descripcion', width: '100' },
                { text: 'Sexo', value: 'Sexo.Descripcion', width: '100' },
                { text: 'Apgar_1', value: 'apgar_1', width: '100' },
                { text: 'Apgar_5', value: 'apgar_5', width: '100' },
                { text: 'Clamplaje Fecha', value: 'ClamplajeFecha', width: '100' },
                { text: 'Orden Hijo en Parto', value: 'NroOrdenHijoEnParto', width: '100' },
                { text: 'Orden Hijo', value: 'NroOrdenHijo', width: '100' },
                { text: 'Tipo Doc', value: 'TipoDocumento.Descripcion', width: '100' },
                { text: 'Nro Documento', value: 'docIdentidad', width: '100' },
                
                { text: '', value: 'actions', align: 'center', width: '60' },
            ],

            items: [],
            loadingMeta: false,
            loadedMeta: false,
            loading: false,

            IdAtencion : null,
            action: null,
            tab: 0,

            tieneAlta: null,
        }
    },

    mounted() {
      //this.getMeta();
    }, 

    computed:{

        condicionMuerto(){
            return this.form.IdCondicionRN == 2
        }
    },

    methods: {

        async open(data){
            this.dialog = true
            this.action = 'create'
            this.clear()
            this.IdAtencion = data.IdAtencion
            this.tieneAlta = data.TieneAlta
            
            if(!this.loadedMeta) await this.getMeta()
            await this.getNacimientos()
           
        },

        clear(){
            this.form.clear()
            this.form.reset()
            this.action = 'create'
        },

        close(){
            this.clear()
            this.dialog = false
        },

        async onSubmit() {
            try {
                this.form.IdAtencion = this.IdAtencion
                this.saving = this.action != 'delete'
                this.form.clear();
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${this.form.IdNacimiento}`
                const {data} = await this.form.submit(method, url)

                if (this.action == "create") {
                    this.items.push(data.data)
                    this.$toast("success", "Nacimiento registrado!")
                } else if(this.action == 'edit'){
                    const index = this.items.findIndex(x => x.IdNacimiento==data.data.IdNacimiento)
                    this.items.splice(index, 1, data.data)
                    this.$toast("success", "Registro actualizado!")  
                }
                else if(this.action == "delete"){
                    const index = this.items.findIndex(item => item.IdNacimiento == this.form.IdNacimiento)
                    if (index >= 0) {
                        this.items.splice(index, 1)
                        this.$toast("success", "Nacimiento eliminado!")
                    } else this.$toast("error", "No se encontró registro")
                    
                }

                this.clear()

            } catch (error) {
                this.$toast('error', error.message)
                if(error.response && error.response.data && error.response.data.errors){
                    this.errorTab(error.response.data.errors)
                }
            } finally {
                this.saving = false
            }
        },


        async getMeta() {
            try {
                this.loadingMeta = true;
                const params = {service: "getMetaRecienNacidosForm"};
                const { data } = await this.form.get("/enfermeria/common", { params });
                this.meta = data;
                this.loadedMeta = true;

            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loadingMeta = false;
            }
        },

        async getNacimientos() {
            try {
                this.loading = true
                const params = {
                    IdAtencion : this.IdAtencion
                }
                const {data} = await axios.get("/enfermeria/nacimiento", {params})
                this.items = data.data               
                
            } catch (error) {
                this.$toast("error", error.message)
            } finally {
                this.loading = false
            }
        },

        errorTab(validationErrors){

            for (const [field, messages] of Object.entries(validationErrors)) {
                if(field == 'Diagnosticos'){
                    this.tab = 1
                    return
                }else {
                    this.tab = 0
                    return
                }
            }
        },

        clickCrud(action = 'create', item = null, index = null) {
            this.action = action
            if(action == 'delete'){
                this.form.IdNacimiento = item.IdNacimiento
                this.onSubmit(item.IdNacimiento)
                return
            }
            this.form.fill(item)
            
        },

    }
}
</script>

<style scoped>
/* Color de la pestaña activa */
.active-tab {
    background-color: #2469a6 !important;  /* Azul primario (puedes cambiarlo) */
    font-weight: bold;
    color: rgb(255, 255, 255);
}

/* Color de las pestañas inactivas */
.custom-tab {
    color: #757575 !important;  /* Gris estándar */
}

/* Barra inferior de la pestaña activa */
.v-tabs-slider {
    background-color: #b2e2ff !important;  /* Coincide con active-tab */
}
.rounded-tab-top {
  border-top-left-radius: 5px !important;
  border-top-right-radius: 5px !important;
  /* margin: 0 2px !important; Espaciado entre pestañas */
}
</style>
