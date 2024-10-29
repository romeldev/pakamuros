<template>
    <v-card >
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn icon color="primary" small class="ml-1"
                @click="clickCrud('create', null, null)"
                v-if="!selector && $canItem('PacienteCE', 'Agregar')"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>
            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text >
            <v-row dense>
                <!-- fitro -->

                        <!-- NroDocumento -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                type="search" clearable
                                label="N° Historia Clínica"
                                v-model="form.NroDocumento"
                                hide-details="auto"
                                :error="form.errors.has('NroDocumento')"
                                :error-messages="form.errors.get('NroDocumento')"
                                @search="getData()"
                                ref="NroDocumento"
                                autofocus
                            ></v-text-field>
                        </v-col>

                        <!-- NroHistoriaClinica -->
                        <v-col cols="12" sm="6" md="3">
                            <v-text-field dense outlined
                                type="search" clearable
                                label="N° Archivo"
                                v-model="form.NroHistoriaClinica"
                                hide-details="auto"
                                :error="form.errors.has('NroHistoriaClinica')"
                                :error-messages="form.errors.get('NroHistoriaClinica')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>

                        <!-- AppelidosNombres -->
                        <v-col cols="10" sm="10" md="4">
                            <v-text-field dense outlined
                                type="search" clearable
                                label="Apellidos"
                                v-model="form.AppelidosNombres"
                                hide-details="auto"
                                :error="form.errors.has('AppelidosNombres')"
                                :error-messages="form.errors.get('AppelidosNombres')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>
                        <v-col cols="2" sm="2" md="2">
                            <v-btn fab small class="primary right" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                        </v-col>
                        <v-col cols="12" class="mt-2 mb-2">
                            <v-data-table dense
                                :headers="_headers"
                                :items="items"
                                disable-sort
                                disable-filtering
                                disable-pagination
                                hide-default-footer
                                :loading="loading"
                                class="elevation-2 rounded"
                            >
                                <template v-slot:[`item.ApellidosNombres`]="{ item }">
                                    {{ item.ApellidosNombres | capitalize }}
                                </template>
                                <template v-slot:[`item.FechaNacimiento`]="{ item }" >
                                    {{ item.FechaNacimiento | moment('DD/MM/YYYY') }}
                                </template>


                                <template v-slot:[`item.actions`]="{ item, index }" >
                                    <!-- <v-btn v-if="$canItem('PacienteCE', 'Modificar')" @click="clickCrud('edit', item, index )" icon small>
                                        <v-icon color="success" small>mdi-pencil</v-icon>
                                    </v-btn>
                                    <v-btn v-if="$canItem('PacienteCE', 'Eliminar')" @click="clickCrud('delete', item, index )" icon small>
                                        <v-icon color="error" small>mdi-delete</v-icon>
                                    </v-btn>-->



                                    <v-menu offset-y>
                                        <template v-slot:activator="{ on, attrs }">
                                            <v-btn icon small
                                                v-bind="attrs"
                                                v-on="on"
                                            >
                                                <v-icon small>mdi-cog</v-icon>
                                            </v-btn>
                                        </template>
                                        <v-list class="py-0 align-items-left" dense>
                                            <!-- <v-list-item @click="goHojaFiliacion(item.IdPaciente)" icon title="Generar Reporte">
                                                <v-list-item-title><v-icon color="blue">mdi-file-pdf-box</v-icon></v-list-item-title>
                                            </v-list-item> -->
                                            <v-list-item @click="clickCrud('show', item, index )" v-if="$canItem('PacienteCE', 'Modificar')">
                                                <v-list-item-title>
                                                    <v-icon small left>mdi-eye</v-icon>
                                                    Ver
                                                </v-list-item-title>
                                            </v-list-item>
                                            <v-list-item @click="clickCrud('edit', item, index )" v-if="$canItem('PacienteCE', 'Modificar')">
                                                <v-list-item-title class="success--text">
                                                    <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                                    Editar
                                                </v-list-item-title>
                                            </v-list-item>
                                            <v-list-item @click="clickCrud('delete', item, index )" v-if="$canItem('PacienteCE', 'Eliminar')">
                                                <v-list-item-title class="error--text">
                                                    <v-icon small class="error--text" left>mdi-delete</v-icon>
                                                    Eliminar
                                                </v-list-item-title>
                                            </v-list-item>

                                        </v-list>

                                    </v-menu>
                                    <v-btn @click="goHojaFiliacion(item.IdPaciente)" icon small title="Generar Reporte">
                                        <v-icon color="red">mdi-file-pdf-box</v-icon>
                                    </v-btn>
                                </template>


                                <template v-slot:[`item.selector`]="{ item }" >
                                    <v-btn @click="$emit('click:select', {item} )" icon small>
                                        <v-icon small>mdi-cursor-pointer</v-icon>
                                    </v-btn>
                                </template>
                            </v-data-table>
                        </v-col>
                        <v-col cols="12" sm="2" md="2">
                            <v-select
                                dense
                                outlined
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
                                total-visible="7"
                                @input="getData()"
                            ></v-pagination>
                        </v-col>
            </v-row>


        </v-card-text>
        <!-- <v-card-actions>
            <div style="width: 120px;">
                <v-select dense outlined
                    v-model="itemsPerPage"
                    :items="[10, 25, 50, 100]"
                    label="Item por pagina"
                    hide-details="auto"
                    @change="getData()"
                ></v-select>
            </div>
            <v-pagination class="mx-auto"
                v-model="page"
                :length="pageCount"
                total-visible="7"
                @input="getData(false)"
            ></v-pagination>
        </v-card-actions> -->
    </v-card>
</template>

<script>
export default {
    props: {
        selector: { type: Boolean },
    },

    data() {
        return {
            icon: 'mdi-folder-account-outline',
            title: 'PACIENTES',
            loading: false,

            form: new Form({
                NroDocumento: null,
                NroHistoriaClinica: null,
                AppelidosNombres: null,
                // BuscarPor: 'NroDocumento', //NroDocumento, NroHistoria, AppelidosNombres
            }),

            filters: [
                {value: 'NroDocumento', text: 'Documento' },
                {value: 'NroHistoria', text: 'Historia' },
                {value: 'Apellidos', text: 'Apellidos' },
                {value: 'Nombres', text: 'Nombres' },
            ],

            headers: [
                { text: 'N° Archivo', value: 'NroHistoriaClinica', align: 'center' },
                { text: 'Paciente', value: 'ApellidosNombres' },
                { text: 'N° Documento', value: 'DocIdentidad' },
                { text: 'N° Historia Clínica', value: 'NroDocumento', align: 'center' },
                // { text: 'Ficha Familiar', value: 'FichaFamiliar' },
                { text: 'Fecha Nacimiento', value: 'FechaNacimiento', align: 'center' },
                // { text: 'Tipo', value: 'DescripcionTipoNumeracion' },
            ],

            items: [],

            page: 1,
            pageCount: 0,
            itemsPerPage: 10,

            loadItemsAtFirstTime: false,
            loadedMeta: false,
            loadingMeta: false,
        }
    },


    mounted() {
        // this.getData()
    },

    computed: {
        _headers() {
            let newHeaders = this.headers
            if( this.selector ){
                newHeaders.unshift({ text: '', value: 'selector' })
            }else{
                newHeaders.push({ text: '', value: 'actions' })
            }
            return newHeaders
        }
    },

    methods: {
        goHojaFiliacion(IdPaciente) {
            window.open(`/archivoclinico/pacientes/${IdPaciente}/hoja-filiacion`, '_blank')
        },

        clickCrud(action='create', item=null, index=null) {
            this.$emit('click:crud', {action, item, index})
        },

        clearFiltro() {
            this.form.clear()
            this.form.reset()
            this.items = []
            this.page = 1
            this.pageCount = 0
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                }
                const {data} = await this.form.get('/emergencia/pacientes', {params})
                this.items = data.data
                this.pageCount = data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdPaciente==item.IdPaciente)
                this.items.splice(index, 1, item)
            }else if(action=='delete'){
                this.getData();
            }else{
                this.clearFiltro()
            }
        }
    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
