<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
            <b>{{ title }}</b>
            <v-btn small icon color="primary" class="ml-1" @click="clickCrud()">
                <v-icon>mdi-plus</v-icon>
            </v-btn>
            <v-btn small icon color="success" class="ml-1" @click="iniciarDuplicacion" v-if="!duplicacionActiva">
                <v-icon>mdi-play</v-icon>
            </v-btn>
            <v-btn small icon color="error" class="ml-1" @click="finalizarDuplicacion" v-else>
                <v-icon>mdi-stop</v-icon>
            </v-btn>
            <!-- Cronómetro -->
            <v-chip v-if="duplicacionActiva" class="ml-2" color="primary">
                <v-icon left>mdi-timer</v-icon>
                {{ tiempoTranscurrido }}
            </v-chip>
        </v-card-title>
        <v-divider class="ma-0 mb-2"></v-divider>
        <v-card-text>
            <v-row dense>
                <v-col cols="10" sm="6" md="5">
                    <v-text-field dense outlined
                        label="Descripción"
                        v-model="form.Descripcion"
                        hide-details clearable
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="2" sm="2" md="2">
                    <v-btn class="primary" fab small @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" class="mt-2 mb-2">
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        class="elevation-2 rounded"
                        disable-sort
                        disable-pagination
                        disable-filtering
                        hide-default-footer
                        :loading="loading">
                        
                        <template v-slot:[`item.actions`]="{ item, index }">
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on"
                                        v-if="$canItem('Servicios', 'Consultar') || $canItem('Servicios', 'Modificar') || $canItem('Servicios', 'Eliminar')"
                                    >
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>

                                <v-list dense>
                                    <v-list-item @click="clickCrud('show', item, index)">
                                        <v-icon small left>mdi-eye</v-icon>
                                        <v-list-item-title>Ver</v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item, index)">
                                        <v-icon class="success--text" small left>mdi-pencil</v-icon>
                                        <v-list-item-title class="success--text">Editar</v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item, index)">
                                        <v-icon class="error--text" small left>mdi-delete</v-icon>
                                        <v-list-item-title class="error--text">Eliminar</v-list-item-title>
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
                    <v-pagination class="mx-auto"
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
            icon: 'mdi-account-switch',
            title: 'Prueba',
            apiResource: '/common/prueba',
            loading: false,
            headers: [
                { text: 'ID', value: 'IdPrueba', width: 80, align: 'center' },
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Fecha y Hora', value: 'FechaRegistro' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],
            form: new Form({
                IdPrueba: null,
                Descripcion: null,
            }),
            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,
            duplicacionActiva: false, // Controlar si la duplicación está activa
            intervalo: null, // Almacenar el intervalo de duplicación
            tiempoInicio: null, // Almacenar el tiempo de inicio
            tiempoTranscurrido: '00:00:00', // Mostrar el tiempo transcurrido
            intervaloReloj: null, // Almacenar el intervalo del cronómetro
        };
    },
    mounted() {
        this.getData();
    },
    methods: {
        clickCrud(action = 'create', item = null) {
            this.$emit('click:crud', { action, item });
        },
        async getData(resetPage = true) {
            if (resetPage) this.page = 1;
            try {
                this.loading = true;
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                };
                const { data } = await axios.get(`${this.apiResource}`, { params });
                this.items = data.data;
                this.pageCount = data.data.length == 0 ? 0 : data.meta.last_page;
            } catch (error) {
                this.$toast('error', error.message);
            } finally {
                this.loading = false;
            }
        },
        async iniciarDuplicacion() {
            try {
                await axios.post(`${this.apiResource}/iniciar-duplicacion`);
                this.duplicacionActiva = true;
                this.tiempoInicio = new Date(); // Guardar el tiempo de inicio
                this.iniciarContador();
                this.iniciarCronometro();
                this.$toast('success', 'Duplicación iniciada');
                this.getData();
            } catch (error) {
                this.$toast('error', error.message);
            }
        },
        async finalizarDuplicacion() {
            try {
                await axios.post(`${this.apiResource}/finalizar-duplicacion`);
                this.duplicacionActiva = false;
                clearInterval(this.intervalo); // Detener el intervalo de duplicación
                clearInterval(this.intervaloReloj); // Detener el cronómetro
                this.tiempoTranscurrido = '00:00:00'; // Reiniciar el cronómetro
                this.$toast('success', 'Duplicación detenida');
                this.getData();
            } catch (error) {
                this.$toast('error', error.message);
            }
        },
        iniciarContador() {
            this.intervalo = setInterval(async () => {
                try {
                    const { data } = await axios.post(`${this.apiResource}/duplicar-ultimo-registro`);
                    if (data) {
                        this.items.unshift(data); // Agregar el nuevo registro al inicio de la lista
                    }
                } catch (error) {
                    this.$toast('error', error.message);
                }
            }, 30000); // 120000 ms = 2 minutos
        },
        iniciarCronometro() {
            this.intervaloReloj = setInterval(() => {
                const ahora = new Date();
                const diferencia = ahora - this.tiempoInicio; // Diferencia en milisegundos
                const horas = Math.floor(diferencia / 3600000); // 1 hora = 3600000 ms
                const minutos = Math.floor((diferencia % 3600000) / 60000); // 1 minuto = 60000 ms
                const segundos = Math.floor((diferencia % 60000) / 1000); // 1 segundo = 1000 ms
                this.tiempoTranscurrido = `${this.pad(horas)}:${this.pad(minutos)}:${this.pad(segundos)}`;
            }, 1000); // Actualizar cada segundo
        },
        pad(num) {
            return num.toString().padStart(2, '0'); // Formatear a dos dígitos
        },
        updateItem(event) {
            if (event.action === 'create') {
                // this.items.unshift(event.item); // Agregar el nuevo registro al inicio
                this.getData();
            } else if (event.action === 'edit') {
                const index = this.items.findIndex(x => x.IdPrueba === event.item.IdPrueba);
                if (index !== -1) {
                    this.items.splice(index, 1, event.item); // Actualizar el registro
                    this.getData();
                }
            } else if (event.action === 'delete') {
                const index = this.items.findIndex(x => x.IdPrueba === event.item.IdPrueba);
                if (index !== -1) {
                    this.items.splice(index, 1); // Eliminar el registro
                }
            }
        },
    },
};
</script>