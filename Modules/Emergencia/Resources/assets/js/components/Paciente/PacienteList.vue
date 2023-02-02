<template>
    <v-card outlined>
        <v-card-title>
            <v-row>
                <v-col cols="12" class="d-flex">
                    <v-icon left>{{icon}}</v-icon>
                    {{ title }}
                    <v-btn left icon class="ml-3" @click="onSearch()">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>

                    <v-spacer></v-spacer>
                    <v-btn color="primary"
                        small
                        @click="clickCrud('create', null, null)"
                        v-if="!selector"
                    >
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn>

                    <v-btn @click="$emit('click:close')" icon v-else>
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-col>

                <!-- fitro -->
                <v-col cols="12">
                    <v-row>
                        <!-- NroDocumento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="N° Documento"
                                v-model="form.NroDocumento"
                                hide-details="auto"
                                :error="form.errors.has('NroDocumento')"
                                :error-messages="form.errors.get('NroDocumento')"
                                @search="onSearch()"
                                ref="NroDocumento"
                                autofocus
                            ></v-text-field>
                        </v-col>

                        <!-- NroHistoriaClinica -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="N° Historia"
                                v-model="form.NroHistoriaClinica"
                                hide-details="auto"
                                :error="form.errors.has('NroHistoriaClinica')"
                                :error-messages="form.errors.get('NroHistoriaClinica')"
                                @search="onSearch()"
                            ></v-text-field>
                        </v-col>

                        <!-- AppelidosNombres -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="Apellidos"
                                v-model="form.AppelidosNombres"
                                hide-details="auto"
                                :error="form.errors.has('AppelidosNombres')"
                                :error-messages="form.errors.get('AppelidosNombres')"
                                @search="onSearch()"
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
                :loading="loading"
                :options.sync="options"
                :server-items-length="totalItems"
                mobile-breakpoint="0"
            >
                <template v-slot:[`item.FechaNacimiento`]="{ item }" >
                    {{ item.FechaNacimiento | moment('DD/MM/YYYY') }}
                </template>
                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-btn @click="clickCrud('edit', item, index )" icon small>
                        <v-icon small>mdi-pencil</v-icon>
                    </v-btn>
                    <v-btn @click="clickCrud('delete', item, index )" icon small>
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                </template>
                <template v-slot:[`item.selector`]="{ item }" >
                    <v-btn @click="$emit('click:select', {item} )" icon small>
                        <v-icon small>mdi-cursor-pointer</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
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
            }),

            headers: [
                { text: 'Historia', value: 'NroHistoriaClinica' },
                { text: 'Paciente', value: 'ApellidosNombres' },
                { text: 'Doc.ID', value: 'DocIdentidad' },
                { text: 'N° Documento', value: 'NroDocumento' },
                { text: 'Ficha Familiar', value: 'FichaFamiliar' },
                { text: 'F.Nacimiento', value: 'FechaNacimiento' },
                { text: 'Tipo', value: 'DescripcionTipoNumeracion' },
            ],

            items: [],

            meta: { },

            options: {
                page: 1,
                itemsPerPage: 10,
            },
            totalItems: 0,

            loadItemsAtFirstTime: false,
        }
    },

    watch: {
        options: {
            deep: true,
            handler (value, oldValue) {
                if( value != oldValue ) {
                    this.getData()
                }
            },
        },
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
        clickCrud(action='create', item=null, index=null) {
            this.$emit('click:crud', {action, item, index})
        },

        clearFiltro() {
            this.form.clear()
            this.form.reset()
            this.options.page = 1
            this.items = []
            // this.getData()
        },

        setFocus(ref) {
            this.$nextTick( () => {
                this.$refs[ref].focus()
            })
        },

        onSearch() {


            if(this.options.page==1){
                this.getData()
            }else{
                this.options.page = 1 //busca en automatico
            }
        },

        async getData() {
            if(!this.loadItemsAtFirstTime){
                this.loadItemsAtFirstTime = true
                return
            }

            // console.log('_getData with page', this.options.page)

            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    page: this.options.page,
                    itemsPerPage: this.options.itemsPerPage,
                }
                const {data} = await this.form.get('/emergencia/pacientes', {params})
                this.items = data.data
                this.totalItems = data.meta.total
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            console.log(action, item, index)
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

<style>

</style>
