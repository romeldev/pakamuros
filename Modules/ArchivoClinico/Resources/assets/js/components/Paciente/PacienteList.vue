<template>
    <v-card outlined class="mt-2">
        <v-card-title>
            <v-row>
                <v-col cols="12" class="d-flex">
                    <v-icon left>{{icon}}</v-icon>
                    {{ title }}
                    <v-spacer></v-spacer>
                    <!-- <v-text-field dense outlined
                        type="search"
                        placeholder="Buscar filtro"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @search="getData()"
                        class="input-prepend"
                    >
                        <template #prepend>
                            <div style="width: 150px;">
                                <v-select dense outlined
                                    :items="filters"
                                    placeholder="Filtro"
                                    v-model="form.BuscarPor"
                                    hide-details="auto"
                                    :error="form.errors.has('BuscarPor')"
                                    :error-messages="form.errors.get('BuscarPor')"
                                    @search="getData()"
                                ></v-select>
                            </div>
                        </template>
                    </v-text-field> -->
                    <v-btn color="primary" rounded small
                        @click="clickCrud('create', null, null)"
                        v-if="!selector && $canItem('PacienteCE', 'Agregar')"
                    >
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn>

                    <!--v-btn @click="$emit('click:close')" icon v-else>
                        <v-icon>mdi-close</v-icon>
                    </v-btn-->
                </v-col>

                <!-- fitro -->
                <v-col cols="12">
                    <v-row>
                        <!-- NroDocumento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense outlined
                                type="search"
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
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense outlined
                                type="search"
                                label="N° Archivo"
                                v-model="form.NroHistoriaClinica"
                                hide-details="auto"
                                :error="form.errors.has('NroHistoriaClinica')"
                                :error-messages="form.errors.get('NroHistoriaClinica')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>

                        <!-- AppelidosNombres -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense outlined
                                type="search"
                                label="Apellidos"
                                v-model="form.AppelidosNombres"
                                hide-details="auto"
                                :error="form.errors.has('AppelidosNombres')"
                                :error-messages="form.errors.get('AppelidosNombres')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-col>
            </v-row>
        </v-card-title>

        <v-card-text class="pa-0">
            <v-data-table
                :headers="_headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
                mobile-breakpoint="0"
            >   
                <template v-slot:[`item.ApellidosNombres`]="{ item }"> 
                    {{ item.ApellidosNombres | capitalize }}
                </template>
                <template v-slot:[`item.FechaNacimiento`]="{ item }" >
                    {{ item.FechaNacimiento | moment('DD/MM/YYYY') }}
                </template>
                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-btn v-if="$canItem('PacienteCE', 'Modificar')" @click="clickCrud('edit', item, index )" icon small>
                        <v-icon small>mdi-pencil</v-icon>
                    </v-btn>
                    <v-btn v-if="$canItem('PacienteCE', 'Eliminar')" @click="clickCrud('delete', item, index )" icon small>
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                    <v-btn @click="goHojaFiliacion(item.IdPaciente)" icon small title="Generar Reporte">
                        <v-icon small>mdi-file-pdf-box</v-icon>
                    </v-btn>
                </template>
                <template v-slot:[`item.selector`]="{ item }" >
                    <v-btn @click="$emit('click:select', {item} )" icon small>
                        <v-icon small>mdi-cursor-pointer</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
        <v-card-actions>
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
        </v-card-actions>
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
                { text: 'N° Archivo', value: 'NroHistoriaClinica' },
                { text: 'Paciente', value: 'ApellidosNombres' },
                { text: 'Doc.ID', value: 'DocIdentidad' },
                { text: 'N° Historia Clínica', value: 'NroDocumento' },
                // { text: 'Ficha Familiar', value: 'FichaFamiliar' },
                { text: 'Fecha Nacimiento', value: 'FechaNacimiento' },
                // { text: 'Tipo', value: 'DescripcionTipoNumeracion' },
            ],

            items: [],

            page: 1,
            pageCount: 0,
            itemsPerPage: 10,

            loadItemsAtFirstTime: false,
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
