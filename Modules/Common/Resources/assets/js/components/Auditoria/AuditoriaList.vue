<template>
    <v-card outlined>
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
        </v-card-title>
        <v-divider class="ma-0"></v-divider>

        <v-card-text>
            <v-row dense>
                <v-col cols="6" sm="6" md="3">
                    <v-text-field outlined dense
                        clearable
                        type="date"
                        v-model="form.Fecha"
                        label="Fecha"
                        hide-details="auto"
                    ></v-text-field>
                </v-col>
                <v-col cols="6" sm="6" md="3">
                    <v-text-field outlined dense
                        clearable
                        v-model="form.Tabla"
                        label="Tabla"
                        hide-details="auto"
                    ></v-text-field>
                </v-col>
                <v-col cols="6" sm="6" md="3">
                    <v-text-field outlined dense
                        clearable
                        type="number"
                        v-model="form.IdRegistro"
                        label="Registro"
                        hide-details="auto"
                    ></v-text-field>
                </v-col>
                <v-col cols="6" sm="6" md="3">
                    <v-select outlined dense
                        clearable
                        :items="acciones"
                        v-model="form.Accion"
                        label="Acción"
                        hide-details="auto"
                    ></v-select>
                </v-col>
                <v-col cols="10" sm="6" md="6">
                    <v-autocomplete outlined dense
                        clearable
                        :items="meta.empleados"
                        v-model="form.IdEmpleado"
                        label="Usuario"
                        hide-details="auto"
                        :loading="loadingMeta"
                    ></v-autocomplete>
                </v-col>
                <v-col cols="2" sm="2" md="2">
                    <v-btn fab small @click="getData()" class="primary">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>
                </v-col>
                <v-col cols="12" sm="12" md="12" class="mb-2">
                    <slot name="form"></slot>
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        :loading="loading"
                        class="mt-2 elevation-2 rounded"
                    >

                        <template v-slot:[`item.Procedimiento`]="{ item }" >
                            {{ `${item.CodigoProducto} - ${item.NombreProducto}` }}
                        </template>

                        <template v-slot:[`item.Fecha`]="{ item }" >
                            {{ item.Fecha? $moment(item.Fecha).format('DD/MM/YYYY HH:mm'): '' }}
                        </template>

                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn icon small @click="clickCrud('show', item )">
                                <v-icon small color="success">mdi-eye</v-icon>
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
                        total-visible="6"
                        @input="getData(false)"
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
    data() {
        return {
            icon: 'mdi-database-eye',
            title: 'AUDITORÍA',
            loading: false,
            apiResource: '/common/auditorias',

            form: new Form({
                Fecha: this.$moment().format('YYYY-MM-DD'),
                Tabla: null,
                IdRegistro: null,
                Accion: null,
                IdEmpleado: null,
                // Fecha: this.$moment().format('YYYY-MM-DD'),
                // Fecha: null,
                // Tabla: 'em_ingresos',
                // IdRegistro: 13450,
                // Accion: null,
                // IdEmpleado: null,
            }),

            headers: [
                { text: 'ID', value: 'IdAuditoria', align: 'center' },
                { text: 'Fecha', value: 'Fecha', align: 'center' },
                { text: 'Tabla', value: 'Tabla', align: 'center' },
                { text: 'Registro', value: 'IdRegistro', align: 'center' },
                { text: 'Accion', value: 'Accion', align: 'center' },
                { text: 'Empleado', value: 'Empleado', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 80, align: 'center' },
            ],

            acciones: [
                { value: 'A', text: 'AGREGAR' },
                { value: 'C', text: 'CONSULTAR' },
                { value: 'E', text: 'ELIMINAR' },
                { value: 'M', text: 'MODIFICAR' },
                { value: 'T', text: 'TRANSFERENCIA' },
            ],

            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,


            meta: {
                empleados: [],
            },
            loadingMeta: false,
            loadedMeta: false,
        }
    },

    mounted() {
        this.getMeta()
        this.getData()
    },

    methods: {
        clickCrud(action='create', item=null) {
            this.$emit('click:crud', {action, item})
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
                const {data} = await this.form.get(this.apiResource, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaAuditoriaList',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data.data
                this.loadedMeta = true

                console.log(this.meta)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },
    }
}
</script>

<style>

</style>
