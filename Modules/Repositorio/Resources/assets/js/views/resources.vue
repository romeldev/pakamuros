<template>
    <v-card class="elevation-0">
        <v-card-title>
            <!-- <v-icon left color="#F89C37">mdi-fire</v-icon> -->
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
          
            <v-spacer></v-spacer>


            <v-btn icon
                @click="$refs.ConsultaHistoria.open({nroDocumento: '72918104'})"
                title="Consultar repositorio"
                color="repositorio"
            >
                <v-icon>mdi-database-search</v-icon>
            </v-btn>
            <ConsultaHistoria ref="ConsultaHistoria" />
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <!-- entity_type -->
                <v-col cols="12" sm="6" md="3">
                    <v-select dense outlined
                        label="Modelo"
                        :items="entities"
                        v-model="form.entity_type"
                        hide-details="auto"
                        :error="form.errors.has('entity_type')"
                        :error-messages="form.errors.get('entity_type')"
                    ></v-select>
                </v-col>
                <!-- entity_id -->
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense clearable outlined
                        label="Modelo (ID)"
                        v-model="form.entity_id"
                        hide-details="auto"
                        :error="form.errors.has('entity_id')"
                        :error-messages="form.errors.get('entity_id')"
                    ></v-text-field>
                </v-col>
                <!-- res_type -->
                <v-col cols="12" sm="6" md="3">
                    <v-select dense outlined clearable
                        label="Recurso"
                        :items="_resources"
                        v-model="form.res_type"
                        hide-details="auto"
                        :error="form.errors.has('res_type')"
                        :error-messages="form.errors.get('res_type')"
                    ></v-select>
                </v-col>
                <!-- entity_id -->
                <v-col cols="6" sm="4" md="3">
                    <v-text-field dense clearable outlined
                        label="Recurso (ID)"
                        v-model="form.res_id"
                        hide-details="auto"
                        :error="form.errors.has('res_id')"
                        :error-messages="form.errors.get('res_id')"
                    ></v-text-field>
                </v-col>
                <!-- status -->
                <v-col cols="6" sm="4" md="3">
                    <v-select dense clearable outlined
                        :items="statusOptions"
                        label="Estado"
                        v-model="form.status"
                        hide-details="auto"
                        :error="form.errors.has('status')"
                        :error-messages="form.errors.get('status')"
                    ></v-select>
                </v-col>
                <!-- search -->
                <v-col cols="6" sm="4" md="3">
                    <v-btn fab small @click="getData()" :loading="loading" elevation="1" class="primary">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>
                </v-col>
         
                <v-col cols="12" sm="12" md="12" class="mb-2">
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        :loading="loading"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        class="elevation-2 rounded"
                    >
                        <template v-slot:[`item.entity`]="{ item }" >
                            {{ `${item.entity_type} (${item.entity_id})` }}
                        </template>
                        <template v-slot:[`item.resource`]="{ item }" >
                            {{ `${item.res_type} (${item.res_id})` }}
                        </template>
                        <template v-slot:[`item.res_last_modified`]="{ item }" >
                            {{ item.res_last_modified? $moment(item.res_last_modified).format('DD/MM/YYYY HH:mm:ss') : '-' }}
                        </template>
                        <template v-slot:[`item.status`]="{ item }" >
                            <FhirSyncStatus :text="item.status" />
                        </template>
                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn icon
                                color="info"
                                title="Atender"
                            >
                                <v-icon>mdi-arrow-right-drop-circle</v-icon>
                            </v-btn>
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
</template>

<script>
import FhirSyncStatus from './../components/FhirSync/FhirSyncStatus.vue'
import ConsultaHistoria from '@moduleRepositorio/components/ConsultaHistoria/Index.vue'
export default {
    components: {
        FhirSyncStatus,
        ConsultaHistoria,
    },
    data() {
        return {
            icon: 'mdi-cube',
            title: 'RECURSOS',
            loading: false,

            apiResource: '/repositorio/resources',

            form: new Form({
                entity_type: 'Atencion',
                entity_id: null,
                res_type: null,
                res_id: null,
                status: null,
            }),

            statusOptions: [
                { value: 'pending', text: 'PENDIENTE', color: '', icon: null },
                { value: 'processing', text: 'PROCESANDO', color: 'info', icon: null },
                { value: 'success', text: 'ENVIADO', color: 'success', icon: null },
                { value: 'failed', text: 'ERROR', color: 'error', icon: null },
            ],

            entities: [
                {
                    value: 'Atencion',
                    text: 'Atencion',
                    resources: ['Bundle:IPS', 'Encounter'],
                },
                {
                    value: 'Paciente',
                    text: 'Paciente',
                    resources: ['Patient'],
                },
            ],

            headers: [
                { text: 'ID', value: 'id', width: 80},
                { text: 'MODELO', value: 'entity'},
                { text: 'RECURSO', value: 'resource' },
                { text: 'EDICIÓN', value: 'res_last_modified', align: 'center' },
                { text: 'ESTADO', value: 'status', align: 'center', width: 120 },
            ],

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            meta: { servers: [] },
        }
    },

    computed: {
        _resources() {
            const entity = this.entities.find(e => e.value === this.form.entity_type)
            return entity ? entity.resources : []
        },
    },

    mounted() {
        this.getData()
    },

    methods: {
        async getData(resetPage=true) {
            if(resetPage) this.page = 1

            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    items_per_page: this.itemsPerPage,
                    page: this.page,
                }
                const {data} = await this.form.get(this.apiResource, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
    }
}
</script>
