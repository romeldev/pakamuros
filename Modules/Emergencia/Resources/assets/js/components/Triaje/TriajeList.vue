<template>
    <v-card outlined>
        <v-card-title>
            <v-row>
                <v-col cols="12" class="d-flex">
                    <v-icon left>{{icon}}</v-icon>
                    {{ title }}
                    <v-spacer></v-spacer>
                    <v-btn color="primary"
                        small text
                        @click="clickCrud('create', null, null)"
                    >
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn>
                </v-col>

                <v-col cols="12">
                    <v-row>
                        <!-- IdTriaje -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="ID Triaje"
                                v-model="form.IdTriaje"
                                hide-details="auto"
                                :error="form.errors.has('IdTriaje')"
                                :error-messages="form.errors.get('IdTriaje')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>

                        <!-- NroDocumento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="N° Documento"
                                v-model="form.NroDocumento"
                                hide-details="auto"
                                :error="form.errors.has('NroDocumento')"
                                :error-messages="form.errors.get('NroDocumento')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>

                        <!-- ApellidosNombres -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="Paciente"
                                v-model="form.ApellidosNombres"
                                hide-details="auto"
                                :error="form.errors.has('ApellidosNombres')"
                                :error-messages="form.errors.get('ApellidosNombres')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>
                        <!-- Fecha -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense clearable
                                type="date"
                                label="Fecha"
                                v-model="form.Fecha"
                                hide-details="auto"
                                :error="form.errors.has('v')"
                                :error-messages="form.errors.get('Fecha')"
                                @keyup.enter="getData()"
                            ></v-text-field>
                        </v-col>
                    </v-row>
                </v-col>
            </v-row>
        </v-card-title>

        <v-card-text class="px-0 py-0">
            <v-data-table
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                :loading="loading"
                :options.sync="options"
                :server-items-length="totalItems"
                mobile-breakpoint="0"
            >
                <template v-slot:[`item.created_at`]="{ item }" >
                    {{ item.created_at | moment('L LT')}}
                </template>
                <template v-slot:[`item.ServicioEnvio`]="{ item }" >
                    <span v-if="item.SeEnviaAServicio">
                        {{ item.ServicioEnvio }}
                    </span>
                    <span v-else>
                        NO
                    </span>
                </template>
                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-btn @click="clickCrud('edit', item, index )" icon small>
                        <v-icon small>mdi-pencil</v-icon>
                    </v-btn>

                    <v-btn @click="clickCrud('delete', item, index )" icon small>
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        IdTipoServicio: {
            type: Number,
            require: true
        },
        IdServicioIngreso: {
            type: Number,
            require: true
        },
    },

    data() {
        return {
            icon: 'mdi-stethoscope',

            title: 'TRIAJES',

            loading: false,

            form: new Form({
                IdTriaje: null,
                IdTipoServicio: this.IdTipoServicio,
                NroDocumento: null,
                ApellidosNombres: null,
                Fecha: this.$moment().format('YYYY-MM-DD'),
            }),

            headers: [
                { text: 'ID', value: 'IdTriaje' },
                { text: 'T.ATENCION', value: 'TipoAtencionText' },
                { text: 'Fecha', value: 'created_at' },
                { text: 'Documento', value: 'NroDocumento' },
                { text: 'Paciente', value: 'ApellidosNombres' },
                { text: 'Servicio.Deriv', value: 'Servicio' },
                { text: 'Responsable', value: 'Empleado' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            meta: {},

            options: {
                page: 1,
                itemsPerPage: 15,
            },
            totalItems: 0,
        }
    },

    watch: {
        options: {
            deep: true,
            handler () {
                this.getData()
            },
        },
    },

    mounted() {
        // var name = ""
        // name = undefined
        // name = null

    },

    methods: {
        clickCrud(action='create', item=null, index=null) {
            this.$emit('click:crud', {action, item, index})
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                }
                const {data} = await this.form.get('/emergencia/triajes', {params})
                this.items = data.data
                this.totalItems = data.meta.total
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdTriaje==item.IdTriaje)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                // const index = this.items.findIndex(x => x.Id==item.Id)
                // this.items.splice(index, 1)
                this.getData()
            }else{
                // this.items.push(item)
                this.getData()
            }
        }
    }
}
</script>

<style>

</style>
