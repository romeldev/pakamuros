<template>
    <v-card class="elevation-0">
        <v-card-subtitle>
            <fieldset>
                <legend class="full-width">
                <v-row>
                    <v-col cols="auto">
                        <v-chip small label outlined>
                            <v-icon left small>{{ icon }}</v-icon>
                            {{ title }}
                        </v-chip>
                    </v-col>
                    <v-spacer></v-spacer>
                    <v-col cols="auto">
                        <v-btn
                            color="success" small
                            :loading="loading"
                            :disabled="loading"
                            @click="generarCorte"
                        >   <v-icon small left>mdi-content-cut</v-icon>
                            Generar Corte
                            <template v-slot:loader>
                                <span class="custom-loader">
                                    <v-icon light>mdi-cached</v-icon>
                                </span>
                            </template>
                        </v-btn>
                    </v-col>
                </v-row>
            </legend>
            <v-row>
                <!-- DesdeFecha -->
                <v-col cols="12" sm="5" md="3">
                    <v-text-field dense clearable outlined
                        type="date"
                        label="Desde"
                        v-model="form.DesdeFecha"
                        hide-details="auto"
                        :error="form.errors.has('DesdeFecha')"
                        :error-messages="form.errors.get('DesdeFecha')"
                        @keyup.enter="getData()"
                        :max="form.HastaFecha"
                    ></v-text-field>
                </v-col>
                <!-- HastaFecha-->
                <v-col cols="10" sm="5" md="3">
                    <v-text-field dense clearable outlined
                        type="date"
                        label="Hasta"
                        v-model="form.HastaFecha"
                        hide-details="auto"
                        :error="form.errors.has('HastaFecha')"
                        :error-messages="form.errors.get('HastaFecha')"
                        @keyup.enter="getData()"
                        :min="form.DesdeFecha"
                        :max="getCurrentDate()"
                    ></v-text-field>
                </v-col>
                <v-col cols="auto">
                    <v-btn class="primary" fab small @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
            </v-row>
            </fieldset>
        </v-card-subtitle>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" class="mb-2 mt-2">
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        disable-sort
                        disable-pagination
                        disable-filtering
                        hide-default-footer
                        :loading="loading"
                        class="elevation-2 rounded"
                    >   
                        <template v-slot:[`item.camasDisponibles`]="{ item }" >
                            <v-chip rounded color="primary" dark small>
                              {{ (item.camasDisponibles)}}
                            </v-chip>
                        </template>
                        <template v-slot:[`item.camasOcupadas`]="{ item }" >
                            <v-chip rounded color="warning" dark small>
                              {{ (item.camasOcupadas)}}
                            </v-chip>
                        </template>
                        <template v-slot:[`item.camasInoperativas`]="{ item }" >
                            <v-chip rounded color="#D9D9D9" class="black--text" dark small>
                              {{ (item.camasInoperativas)}}
                            </v-chip>
                        </template>
                        <template v-slot:[`item.camasAdicionales`]="{ item }" >
                            <v-chip rounded color="#238265" dark small>
                              {{ (item.camasAdicionales)}}
                            </v-chip>
                        </template>
                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on"
                                    >
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>

                                <v-list dense>
                                    <!-- <v-list-item @click="clickCrud('show', item, index)">
                                        <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item> -->
                                    <v-list-item @click="exportExcel(item)">
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" dark left>mdi-microsoft-excel</v-icon>
                                            Exportar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="exportPdf(item)">
                                        <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" dark left>mdi-file-pdf-box</v-icon>
                                            Exportar
                                        </v-list-item-title>
                                    </v-list-item>
                                </v-list>
                            </v-menu>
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
                        total-visible="7"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

  <script>

export default {
    data() {
        return {
            icon: 'mdi-content-cut',
            title: 'CORTE DE CAMAS',
            apiResource: '/common/cortecama', //referencia a mi Routes/web.php
            loading: false,
            headers: [
                { text: 'ID Corte', value: 'IdCorteCama', align: 'center', width: 100, },
                { text: 'Camas Disponibles', value: 'camasDisponibles', align: 'center'},
                { text: 'Camas Ocupadas', value: 'camasOcupadas', align: 'center'},
                { text: 'Camas Inoperativas', value: 'camasInoperativas', align: 'center'},
                { text: 'Camas Adicionales', value: 'camasAdicionales', align: 'center'},
                { text: 'Usuario Corte', value: 'UsuarioCorte'},
                { text: 'Fecha de Corte', value: 'FechaCorte', align: 'center'},
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],
            form: new Form({
                DesdeFecha: this.getFirstDayOfMonth(),
                HastaFecha: this.getCurrentDate()
            }),
            items: [],
                itemsPerPage: 10,
                pageCount: 0,
                page: 1,
        };
    },
    mounted() {
        this.getData()
    },

    methods: {
        async generarCorte() {
            this.loading = true;
            try {
                const response = await axios.post('/common/gestioncamas/generarCorte');
                this.$toast('success', response.data.message || 'Corte generado con éxito');
                this.getData()
            } catch (error) {
                const errorMessage = error.response?.data?.message || 'Error al generar el corte';
                this.$toast.error(errorMessage);
            } finally {
                this.loading = false;
            }
        },
        clickCrud(action = 'create', item = null) {
            this.$emit('click:crud', { action, item })
        },
        getFirstDayOfMonth() {
            const date = new Date();
            return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-01`;
        },
        getCurrentDate() {
            const date = new Date();
            return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
        },
        async getData(resetPage = true) {
            if (resetPage) this.page = 1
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
        exportExcel(item) {
            window.open(`${this.apiResource}/excel/${item.IdCorteCama}/generar-excel`, '_blank');
        },
        exportPdf(item) {
            window.open(`${this.apiResource}/pdf/${item.IdCorteCama}/generar-pdf`, '_blank')
        },

    } //revisado
  };
</script>
