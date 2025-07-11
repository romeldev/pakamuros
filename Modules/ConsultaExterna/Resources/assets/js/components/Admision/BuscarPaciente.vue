<template>
    <v-dialog
        v-model="dialog"
        scrollable width="950"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined>
            <v-card-title>
                <v-row>
                    <v-col cols="12" class="d-flex">
                        <v-icon left>{{icon}}</v-icon>
                        <span class="mt-1">{{ title }}</span>


                        <div style="width: 300px;">
                            <v-text-field dense outlined rounded
                                class="ml-5"
                                label="N° Documento | Nombre"
                                v-model="form.BuscarTexto"
                                hide-details="auto"
                                autofocus
                                @keyup.enter="getData()"
                            ></v-text-field>
                        </div>

                        <v-spacer></v-spacer>

                        <v-chip rounded class="mt-2 mr-3" small color="primary"
                            @click="onNew()"
                        >
                            <v-icon small>mdi-plus</v-icon>&nbsp;Nuevo
                        </v-chip>

                        <v-btn dark fab x-small color="error" @click="close()" tabindex="-1">
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                    </v-col>
                </v-row>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text>
                <v-row dense>
                    <v-col cols="12" class="mb-2 mt-2">
                        <v-data-table dense
                            :headers="headers"
                            :items="items"
                            :loading="loading"
                            disable-sort
                            disable-filtering
                            disable-pagination
                            hide-default-footer
                            class="elevation-2 rounded"
                        >
                            <template v-slot:[`item.actions`]="{ item }" >
                                <v-btn @click="onSelect(item)" icon small title="Ver Admision">
                                    <v-icon>mdi-cursor-pointer</v-icon>
                                </v-btn>
                            </template>
                            <template v-slot:[`item.FechaNacimiento`]="{ item }" >
                                {{  item.FechaNacimiento? $moment(item.FechaNacimiento).format('DD/MM/YYYY'): null }}
                            </template>
                        </v-data-table>
                    </v-col>
                    <v-col cols="12" sm="2" md="2">
                        <v-select dense outlined
                            v-model="itemsPerPage"
                            :items="[10, 25, 50, 100]"
                            label="Ítems por página"
                            hide-details="auto"
                            @change="getData()"
                        ></v-select>
                    </v-col>
                    <v-col cols="12" sm="10" md="10">
                        <v-pagination
                            v-model="page"
                            :length="pageCount"
                            total-visible="5"
                            @input="getData(false)"
                        ></v-pagination>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
        <PacienteForm ref="PacienteForm"
            :ce="ce"
            @submited="handlePacienteForm"
        />
    </v-dialog>
</template>

<script>
import PacienteForm from '@moduleArchivo/components/Paciente/PacienteForm.vue'
export default {

    props: {
        closeAfterSelect: {
            type: Boolean,
            default: true,
        },
        ce: { type: Boolean, default:false }
    },

    components: {
        PacienteForm
    },

    data() {
        return {
            icon: 'mdi-magnify',
            title: 'BUSCAR - PACIENTE',
            apiResource: '/common/search/pacientes',
            dialog: false,

            form: new Form({
                BuscarTexto: null,
            }),

            loading: false,
            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,

            headers: [
                { text: 'Seleccionar', value: 'actions', width: '50px', align: 'center' },
                { text: 'N° Documento', value: 'NroDocumento', align: 'center'  },
                { text: 'Nombres y Apellidos', value: 'ApellidosNombres' },
                { text: 'F. Nacimiento', value: 'FechaNacimiento', align: 'center'  },
            ],
        }
    },

    methods: {
        onNew() {
            this.$emit('click:new')
            this.close()
        },

        async onSelect(data) {
            if(this.ce && this.validaNuevosCamposRequeridos(data)){
                await this.actualiarDatosPaciente(data)
            }else {
                this.$emit('click:select', data)
                if(this.closeAfterSelect) this.close()
            }
            
        },

        async open() {
            this.form.clear()
            this.form.reset()
            this.dialog = true
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.items = []
            this.page = 1
            this.pageCount = 0
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1

            try {
                this.loading = true
                const params = {
                    BuscarTexto: this.form.BuscarTexto,
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                }
                const {data} = await this.form.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
                if (this.items.length == 1) {
                    this.onSelect(this.items[0])
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al obtener los datos')
            } finally {
                this.loading = false
            }
        },

        validaNuevosCamposRequeridos(item){
            let telefono = true
            if(item.TieneTelefono && !item.Telefono) telefono = false
            if(!item.Religion || !item.IdEstadoCivil || !item.IdGradoInstruccion || !item.IdTipoOcupacion || !telefono){
                return true
            }
            return false;
        },

        async actualiarDatosPaciente(item){
            const action = 'edit'
            await this.$refs.PacienteForm.open({action, item})
            this.$refs.PacienteForm.addMessageRequired()
        },

        handlePacienteForm(data){
            this.$emit('click:select', data.item)
            this.close()
        }
    }
}
</script>

<style scoped>
.input-prepend >>> .v-input__prepend-outer {
    margin-top: 0px !important;
}
</style>
