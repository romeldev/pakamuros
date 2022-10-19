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
                        @click="clickCrud('create', {IdAtencion: form.IdAtencion}, null)"
                    >
                        <v-icon left>mdi-plus</v-icon>
                        Nuevo
                    </v-btn>
                </v-col>

                <v-col cols="12">
                    <v-row>
                        <!-- triaje_id -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="ID Triaje"
                                v-model="form.triaje_id"
                                hide-details="auto"
                                :error="form.errors.has('triaje_id')"
                                :error-messages="form.errors.get('triaje_id')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>
                        <!-- nro_documento -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="Documento"
                                v-model="form.nro_documento"
                                hide-details="auto"
                                :error="form.errors.has('nro_documento')"
                                :error-messages="form.errors.get('nro_documento')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>
                        <!-- ap_paterno -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="Ap.Paterno"
                                v-model="form.ap_paterno"
                                hide-details="auto"
                                :error="form.errors.has('ap_paterno')"
                                :error-messages="form.errors.get('ap_paterno')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>
                        <!-- ap_materno -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="Ap.Materno"
                                v-model="form.ap_materno"
                                hide-details="auto"
                                :error="form.errors.has('ap_materno')"
                                :error-messages="form.errors.get('ap_materno')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>
                        <!-- historia -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense
                                type="search"
                                label="Historia"
                                v-model="form.historia"
                                hide-details="auto"
                                :error="form.errors.has('v')"
                                :error-messages="form.errors.get('historia')"
                                @search="getData()"
                            ></v-text-field>
                        </v-col>
                        <!-- fecha -->
                        <v-col cols="12" sm="6" md="4">
                            <v-text-field dense clearable
                                type="date"
                                label="Fecha"
                                v-model="form.fecha"
                                hide-details="auto"
                                :error="form.errors.has('v')"
                                :error-messages="form.errors.get('fecha')"
                                @change="getData()"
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
                hide-default-footer
                :loading="loading"
                mobile-breakpoint="0"
            >
                <template v-slot:[`item.created_at`]="{ item }" >
                    {{ item.created_at | moment('L LT')}}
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
    data() {
        return {
            icon: 'mdi-stethoscope',

            title: 'TRIAJES',

            loading: false,

            form: new Form({
                triaje_id: null,
                nro_documento: null,
                ap_paterno: null,
                ap_materno: null,
                historia: null,
                fecha: this.$moment().format('YYYY-MM-DD'),
            }),

            headers: [
                { text: 'ID', value: 'id' },
                { text: 'Fecha', value: 'created_at' },
                { text: 'Paciente', value: 'paciente' },
                { text: 'Historia', value: 'historia' },
                { text: 'Documento', value: 'nro_documento' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            meta: {},

            IdAtencion: null,

            options: {
                page: 1,
                itemsPerPage: 5,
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
        this.getData()
    },

    methods: {
        clickCrud(action='create', item=null, index=null) {
            if(action=='create'){
                item = {
                    IdAtencion: this.IdAtencion
                }
            }
            this.$emit('click:crud', {action, item, index})
        },

        async getData(IdAtencion) {
            this.IdAtencion = IdAtencion
            try {
                this.loading = true
                const params = {
                    tipo_servicio_id: 2,
                    ...this.form.data(),
                }
                const {data} = await this.form.get('/emergencia/triajes', {params})
                this.items = data.data
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.id==item.id)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.id==item.id)
                this.items.splice(index, 1)
            }else{
                this.items.push(item)
            }
        }
    }
}
</script>

<style>

</style>
