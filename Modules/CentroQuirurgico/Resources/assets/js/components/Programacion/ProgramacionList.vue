<template>
    <v-card outlined>
        <v-card-title class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn small icon color="primary" class="ml-3"
                @click="clickCrud()"
                v-if="$canItem('CatalogoEspecialidades', 'Agregar')"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">

            <v-row class="pa-3">
                <!-- Fecha -->
                <v-col cols="12" sm="6" md="3">
                    <v-text-field dense outlined
                        clearable
                        type="date"
                        label="Fecha"
                        v-model="form.Fecha"
                        hide-details="auto"
                        :error="form.errors.has('Fecha')"
                        :error-message="form.errors.get('Fecha')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <!-- BuscarTexto -->
                <v-col cols="12" sm="6" md="6">
                    <v-text-field dense outlined
                        type="search"
                        placeholder="Buscar Filtro"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @keyup.enter="getData()"
                        class="input-prepend"
                    >
                        <template #prepend>
                            <div style="width: 150px;">
                                <v-select dense outlined
                                    :items="filtros"
                                    placeholder="Filtro"
                                    v-model="form.BuscarPor"
                                    hide-details="auto"
                                    :error="form.errors.has('BuscarPor')"
                                    :error-messages="form.errors.get('BuscarPor')"
                                    @search="getData()"
                                ></v-select>
                            </div>
                        </template>
                    </v-text-field>
                </v-col>
                <!-- Buscar -->
                <v-col cols="12" sm="6" md="3">
                    <v-btn class="info" @click="getData()">
                        BUSCAR
                    </v-btn>
                </v-col>
            </v-row>
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.EsColegiatura`]="{ item }" >
                    <v-icon small color="success" v-if="item.EsColegiatura">mdi-check</v-icon>
                    <v-icon small color="error" v-else>mdi-close</v-icon>
                </template>
                <template v-slot:[`item.EsProgramado`]="{ item }" >
                    <v-icon small color="success" v-if="item.EsProgramado">mdi-check</v-icon>
                    <v-icon small color="error" v-else>mdi-close</v-icon>
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                                v-if="$canItem('CatalogoEspecialidades', 'Consultar') || $canItem('CatalogoEspecialidades', 'Modificar') || $canItem('CatalogoEspecialidades', 'Eliminar')"
                            >
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list class="py-0" dense>
                            <v-list-item @click="clickCrud('show', item, index )" v-if="$canItem('CatalogoEspecialidades', 'Consultar')">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="$canItem('CatalogoEspecialidades', 'Modificar')">
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="$canItem('CatalogoEspecialidades', 'Eliminar')">
                                <v-list-item-title>Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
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
    data() {
        return {
            icon: 'mdi-table',
            title: 'CQX - PROGRAMACIONES',
            apiResource: '/cqx/programaciones',
            loading: false,

            headers: [
                { text: 'ID', value: 'IdProgramacion' },
                { text: 'Sala', value: 'Sala' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'N° Archivo', value: 'NumeroDocumento' },
                { text: 'N° Historia', value: 'NumeroHistoria' },
                { text: 'Edad', value: 'Edad' },
                { text: 'Diagnostico', value: 'Diagnosticos' },
                { text: 'Procedimiento', value: 'Procedimientos' },
                { text: 'Comorbilidad', value: 'Comorbilidades' },
                { text: 'Especialidad', value: 'Especialidad' },
                { text: 'T.Anestesia', value: 'TipoAnestesia' },
                { text: 'Cirujano', value: 'Cirujanos' },
                { text: 'Anestesiologo', value: 'Anestesiologos' },
                { text: 'Observación', value: 'Observacion' },
                { text: 'Tiempo', value: 'Tiempo' },
                { text: '', value: 'actions', width: 80, align: 'center' },
            ],

            form: new Form({
                Fecha: null,
            }),

            items: [],
            itemsPerPage: 50,
            pageCount: 0,
            page: 1,
        }
    },
    mounted() {
        this.getData()
    },

    methods: {
        clickCrud(action='create', item=null){
            this.$emit('click:crud',{action, item})
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const {data} = await axios.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item}){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdEspecialidad == item.IdEspecialidad)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdEspecialidad == item.IdEspecialidad)
                this.items.splice(foundIndex, 1, item)
            }
        },

    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>
