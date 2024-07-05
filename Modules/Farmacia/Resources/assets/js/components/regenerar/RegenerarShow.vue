<template>
    <v-dialog v-model="dialog" width="60rem" persistent>
        <v-card>
            <v-card-title>EJECUTAR REGENERACIÓN DE FARMACIA
                <v-btn elevation="0" x-small @click="closeForm" :disabled="form.busy" color="error" title="Cerrar" fab
                    absolute right>
                    <v-icon color="white">mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row dense class="pa-3">
                    <v-col cols="12" v-if="showRegenerar" class="text-center">
                        <v-alert type="warning" border="left" outlined prominent>
                            <span>
                                <strong>ADVERTENCIA!!!</strong>
                            </span> <br>
                            <span>
                                Una vez iniciado el proceso, este no debe ser detenido ni se debe actualizar la
                                pagina
                            </span>
                        </v-alert>
                        <v-progress-circular :size="50" color="primary" indeterminate v-if="showRegenerar && form.busy">
                        </v-progress-circular>
                    </v-col>
                    <v-col cols="12">
                        <span><strong>Almacen: </strong>{{ form.Almacen }}</span> <br>
                        <span><strong>Usuario: </strong>{{ form.Usuario }}</span> <br>
                        <span><strong>FechaInicio: </strong>{{ form.FechaInicio }}</span> <br>
                        <span><strong>FechaFin: </strong>{{ form.FechaFin }}</span> <br>
                    </v-col>
                    <v-col cols="12">
                        <v-data-table :items="form.Detalles" dense :headers="headers">
                            <template v-slot:item.Estado="{ item }">
                                <v-chip small :color="item.EstadoColor" label outlined>{{ item.Estado }}</v-chip>
                            </template>
                        </v-data-table>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions v-if="showRegenerar">
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="initProcess" :disabled="form.busy" :loading="form.busy">CONTINUAR REGENERACIÓN</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data: () => ({
        apiUrl: "/farmacia/tools/regenerar",
        dialog: false,
        meta: [],
        action: 'read',
        form: new Form({
            id: null,
            IdAlmacen: null,
            IdEmpleado: null,
            Almacen: null,
            Usuario: null,
            FechaInicio: null,
            FechaFin: null,
            Detalles: []
        }),
        headers: [
            { text: 'Estado', value: 'Estado' },
            { text: 'Producto', value: 'Producto' },
            { text: 'Codigo', value: 'Codigo' },
            { text: 'Saldo', value: 'Saldo' },
            { text: 'FechaInicio', value: 'FechaInicio' },
            { text: 'FechaFin', value: 'FechaFin' },
        ]
    }),
    computed: {
        showRegenerar() {
            return this.action != 'read'
        }
    },
    methods: {

        clearForm() {
            this.form.reset();
            this.getData();
        },
        openForm(data, action = 'read') {
            this.dialog = true;
            this.action = action;
            this.form.fill(data);
            this.find(data.id);
        },
        closeForm() {
            this.form.reset();
            this.dialog = false;
        },
        async getResources() {
            try {
                this.form.busy = true;
                let { data } = await this.fetchCommon('listRegenerar');
                this.meta = data;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async find(id) {
            try {
                this.form.busy = true;
                let { data } = await axios.get(`${this.apiUrl}/${id}`);
                this.form.fill(data);
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async initProcess() {
            try {
                this.form.busy = true;
                let { value } = await Swal.fire({
                    title: "ADVERTENCIA",
                    text: "Esta seguro de iniciar el procedimiento?",
                    icon: 'question',
                    showDenyButton: true,
                    confirmButtonText: "SI, EJECUTAR!",
                    denyButtonText: "NO, CANCELAR!",
                });
                if (!value) return;
                let { data } = await this.form.put(`${this.apiUrl}/${this.form.id}`);
                this.form.fill(data);
                this.$toast2('success', 'Proceso registrado exitosamente');
                // this.$emit('event:success');
                this.closeForm();
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
    }
}
</script>

<style></style>
