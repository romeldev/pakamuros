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
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" md="3" class="pr-0">
                        <v-select
                            :items="meta.TipoCondicionRN"
                            v-model="form.IdCondicionRN"
                            label="Condición"
                            dense outlined
                            :error="form.errors.has('IdCondicionRN')"
                            :error-messages="form.errors.get('IdCondicionRN')"
                            hide-details="auto"
                        ></v-select>
                    </v-col>
                    <v-col cols="12" md="3" class="pr-0">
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
                    <v-col cols="12" md="2" class="pr-0">
                        <v-text-field
                            v-model="form.Peso"
                            label="Peso (gr.)"
                            dense outlined
                            :error="form.errors.has('Peso')"
                            :error-messages="form.errors.get('Peso')"
                            hide-details="auto"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2" class="pr-0">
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
                    <v-col cols="12" md="4" class="pr-0">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha Nac."
                            v-model="form.FechaNacimiento"
                            hide-details="auto"
                            :error="form.errors.has('FechaNacimiento')"
                            :error-messages="form.errors.get('FechaNacimiento')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2" class="pr-0">
                        <v-text-field dense outlined
                            label="Apgar 1"
                            v-model="form.apgar_1"
                            hide-details="auto"
                            :error="form.errors.has('apgar_1')"
                            :error-messages="form.errors.get('apgar_1')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2" class="pr-0">
                        <v-text-field dense outlined
                            label="Apgar 5"
                            v-model="form.apgar_5"
                            hide-details="auto"
                            :error="form.errors.has('apgar_5')"
                            :error-messages="form.errors.get('apgar_5')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2" class="pr-0">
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
                    <v-col cols="12" md="4" class="pr-0">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha Clamplaje"
                            v-model="form.ClamplajeFecha"
                            hide-details="auto"
                            :error="form.errors.has('ClamplajeFecha')"
                            :error-messages="form.errors.get('ClamplajeFecha')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" md="3" class="pb-0 pr-0" >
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
                    <v-col cols="12" md="3" class="pb-0 pr-0">
                        <v-text-field dense outlined
                            label="Nro Documento"
                            v-model="form.docIdentidad"
                            hide-details="auto"
                            :error="form.errors.has('docIdentidad')"
                            :error-messages="form.errors.get('docIdentidad')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" md="2" class="pb-0 pr-0">
                        <v-btn color="primary" @click="onSubmit()" :loading="saving">
                            Agregar
                        </v-btn>
                    </v-col>
                    <v-col>
                        <v-data-table dense
                            :headers="headers"
                            :items="items"
                            hide-default-footer
                            disable-pagination
                            disable-filtering
                            disable-sort
                        >
                            <template v-slot:[`item.actions`]="{ item }" >
                                <v-btn icon small @click="onSubmit('delete', item.IdNacimiento)">
                                    <v-icon>mdi-delete-outline</v-icon>
                                </v-btn>
                            </template>
                        </v-data-table>
                    </v-col>
                    
                    <!--v-col cols="12" class="py-0"><v-divider>Diagnosticos de muerte fetal</v-divider></v-col-->
                    <v-col cols="12">
                        <DiagnosticosMuerteFetal
                            ref="DiagnosticosMuerteFetal"
                            :form="form"
                            formKey="DiagnosticosMuerteFetal"
                        />
                        <error-message :message="form.errors.get('DiagnosticosMuerteFetal')" class="ml-2 mt-1"></error-message>
                    </v-col>
                    
                    <!-- IdMedico -->
                    <!--v-col cols="12">
                        <v-text-field dense outlined
                            :label="`Medico ${this.form.IdMedico || ''}`"
                            :value="form.Medico"
                            hide-details="auto"
                            :error="form.errors.has('IdMedico')"
                            :error-messages="form.errors.get('IdMedico')"
                            readonly
                        >
                            <template slot="append">
                                <BuscadorMedico btnText=""
                                    btnIcon @click:row="handleBuscadorMedico"
                                    :IdServicio="form.IdServicio"
                                />
                            </template>
                        </v-text-field>
                    </v-col-->
                </v-row>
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
                EdadSemanas: null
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

            IdAtencion : null,
            action: null,
        }
    },

    mounted() {
      //this.getMeta();
    }, 

    computed:{

        _TiposDocIdentidad(){
            return this.meta.TiposDocIdentidad.filter(doc => doc.IdDocIdentidad == 5 ||  doc.IdDocIdentidad == 7)
        }

    },

    methods: {
        handleBuscadorMedico(medico) {
            this.form.IdMedico = medico.IdMedico
            this.form.Medico = medico.ApellidosNombres
        },

        async open(data){
            this.form.clear()
            this.form.reset()
            //console.log('item::'+JSON.stringify(data))
            //console.log('idatencion::'+data.IdAtencion)
            
            this.form.IdAtencion = data.IdAtencion
            //console.log('atencion::'+this.form.IdAtencion)
            
            if(!this.loadedMeta) await this.getMeta()
            await this.getNacimientos()
           
            this.dialog = true
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async onSubmit(action = "create", Id = null) {
            try {

                this.action = action
                this.saving = action != 'delete'
                this.form.clear();
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST' ? `${this.apiResource}`: `${this.apiResource}/${Id}`
                const {data} = await this.form.submit(method, url)

                if (this.action == "create") {
                    this.items.push(data.data)
                    this.$toast("success", "Nacimiento registrado!")
                } else if(this.action == "delete"){
                    const index = this.items.findIndex(item => item.IdNacimiento == Id)
                    if (index > 0) {
                        this.items.splice(index, 1)
                    }
                    this.$toast("success", "Nacimiento eliminado!")
                }

                this.form.reset()

            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        changeDiagnostico(){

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
                    IdAtencion : this.form.IdAtencion
                }
                const {data} = await axios.get("/enfermeria/nacimiento", {params})
                this.items = data.data
                //console.log('data::'+JSON.stringify(this.items))
                
                
            } catch (error) {
                this.$toast("error", error.message)
            } finally {
                this.loadingMeta = false
            }
        },

    }
}
</script>

<style>

</style>
