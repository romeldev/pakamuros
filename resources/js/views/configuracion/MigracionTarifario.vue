<template>
    <v-card>
        <v-card-title>
            <v-icon left>mdi-folder-arrow-up-down</v-icon>
            Migración de tarifario
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12" class="pb-0">
                    <!-- <h4><v-icon>mdi-folder-arrow-up-down</v-icon> Migración de tarifario</h4>
                    <v-divider class="mt-1 mb-2"></v-divider> -->
                    <div class="alert alert-info pb-0">
                        La opción migración de tarifario te permitirá actualizar los precios y migrar nuevos productos al
                        tarifario.
                        <ul>
                            <li>Cuando se trata únicamente de actualizar precios, se debe consignar que producto/plan se
                                desea actualizar.
                            </li>
                            <li>
                                Cuando se trata de un nuevo producto, por defecto el sistema asume que es precio particular.
                                En ese sentido,
                                debe indicar a qué planes es replicado el precio. Los planes que no son replicados asumirán
                                precio cero.
                                <br>
                                <strong>Nota: </strong>Se recomienda marcar precio es cero cuando se trata de nuevos
                                productos.
                            </li>
                        </ul>
                    </div>

                    <div class="alert alert-danger pb-0" v-if="Object.keys(errors).length > 0">
                        Los siguientes errores han sido identificados:
                        <ul>
                            <div v-for="error in errors">
                                <li>{{ error[0] }}</li>
                            </div>
                        </ul>
                    </div>

                </v-col>
            </v-row>

            <div class="row">
                <div class="col-12 col-md-6">
                    <h5 class="mt-2">OPCIONES</h5>
                    <hr class="mt-0">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="true" v-model="crear_registro"
                            id="chkCrearRegistro">
                        <label class="form-check-label" for="chkCrearRegistro">
                            Crear nuevos ítems si no son identificados por código
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="true" v-model="reemplazar_des"
                            id="chkReemplazarDescripcion">
                        <label class="form-check-label" for="chkReemplazarDescripcion">
                            Reemplazar descripciones (ítems identificados por código)
                        </label>
                    </div>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="true" v-model="actualizar_codminsa"
                            id="chkActualizarCodigoMinsa">
                        <label class="form-check-label" for="chkActualizarCodigoMinsa">
                            Actualizar código MINSA
                        </label>
                    </div>

                    <h5 class="mt-4">PRODUCTO / PLAN</h5>
                    <hr class="mt-0">

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="true" v-model="precio_cero"
                            id="chkPrecioCero">
                        <label class="form-check-label" for="chkPrecioCero">
                            Permitir que se use sin precio, si el valor de precio = 0
                        </label>
                    </div>

                    <p>Seleccione productos planes a crear / reemplazar precios:</p>

                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="true" v-model="seleccionar_todo_precio"
                            id="chkSeleccionarTodoPrecio">
                        <label class="form-check-label" for="chkSeleccionarTodoPrecio">
                            {{ labelSeleccionarTodoPrecio }}
                        </label>
                    </div>

                    <div class="form-check" v-for="(item, i) in tiposFinanciamientoShow" :key="i">
                        <input class="form-check-input" type="checkbox" :value="item.IdTipoFinanciamiento"
                            v-model="tiposFinanciamientoPrecio" :id="item.IdTipoFinanciamiento"
                            :disabled="item.IdTipoFinanciamiento == 1 && crear_registro">
                        <label class="form-check-label" :for="item.IdTipoFinanciamiento">
                            {{ item.IdTipoFinanciamiento }} = {{ item.Descripcion }}
                        </label>
                    </div>

                </div>

                <div class="col-12 col-md-6">
                    <h5 class="mt-2">SUBIR ARCHIVO</h5>
                    <div class="form-group">
                        <div class="alert alert-info pb-0">
                            <ul>
                                <li>La cabecera del archivo debe tener 3 columnas obligatorias, en mayúscula y sin tildes:</li>
                                <ul>
                                    <li>Código</li>
                                    <li>Descripción</li>
                                    <li>Precio</li>
                                    <li>Código MINSA</li>
                                </ul>
                                <li>Asegúrese que todas las celdas incluyan datos.</li>
                                <li>La columna precio no debe contener letras.</li>
                                <li>El archivo Excel a subir solo debe contener una hoja de cálculo.</li>
                            </ul>
                        </div>

                        <div class="custom-file">
                            <input
                                accept=".csv, application/vnd.openxmlformats-officedocument.spreadsheetml.sheet, application/vnd.ms-excel"
                                type="file" class="custom-file-label" id="txtArchivo" name="txtArchivo" ref="txtArchivo" @change="handleFileUpload()">
                            <label class="custom-file-label text-center" for="txtArchivo"><v-icon>mdi-file-arrow-up-down</v-icon><strong>Subir archivo tarifario</strong> </label>
                        </div>
                    </div>

                    <button class="btn btn-primary btn-block" @click="migrar">COMENZAR MIGRACIÓN</button>

                </div>
            </div>
    </v-card-text>
    </v-card>
</template>

<script>
export default {
    name: "MigracionTarifario",
    data: () => ({
        crear_registro: false,
        reemplazar_des: false,
        precio_cero: false,
        seleccionar_todo_precio: false,
        actualizar_codminsa: false,
        archivo: null,
        tiposFinanciamientoShow: [],
        tiposFinanciamientoPrecio: [],
        errors: []
    }),
    created() {
        this.getTiposFinanciamiento();
    },
    computed: {
        labelSeleccionarTodoPrecio() {
            return (this.seleccionar_todo_precio) ? "Desmarcar todo" : "Seleccionar todo";
        },
    },
    watch: {
        seleccionar_todo_precio(valor) {
            if (valor) {
                this.tiposFinanciamientoPrecio = this.tiposFinanciamientoShow.map(a => a.IdTipoFinanciamiento);
            } else {
                this.tiposFinanciamientoPrecio = (this.crear_registro) ? [1] : [];
            }
        },
        crear_registro(valor) {
            if (valor) {
                this.tiposFinanciamientoPrecio.push(1);
            }
        }
    },
    methods: {
        getTiposFinanciamiento() {
            let url = '/api/configuracion/tipos-financiamiento/select';
            axios.post(url, {tipo: 'catalogo-servicio'})
                .then(({data}) => {
                    this.tiposFinanciamientoShow = data;
                });
        },
        migrar() {
            // if (this.tiposFinanciamientoPrecio.length <= 0) {
            //     this.toastError("Debe indicar al menos un tipo de producto/plan");
            //     return;
            // }

            // Estructura para enviar archivos mediantes AJAX
            let formData = new FormData();
            formData.append('archivo', this.archivo);
            const datos = {
                crear_registro: this.crear_registro,
                reemplazar_des: this.reemplazar_des,
                precio_cero: this.precio_cero,
                actualizar_codminsa: this.actualizar_codminsa,
                tiposFinanciamiento: this.tiposFinanciamientoPrecio
            }
            formData.append('propiedades', JSON.stringify(datos));
            // formData.append('crear_registro', this.crear_registro);
            // formData.append('reemplazar_des', this.reemplazar_des);
            // formData.append('precio_cero', this.precio_cero);
            // formData.append('tiposFinanciamiento', this.tiposFinanciamientoPrecio);

            // Enviar archivo mediante axios
            let url = '/api/configuracion/catalogo-servicio/migrar';
            axios.post(url, formData,{ headers: {"Content-Type": "multipart/form-data"}})
                .then(({data}) => {
                    this.errors = [];
                    this.toastSuccess(data.message);
                })
                .catch((error) => {
                    if (error.response.status === 422) {
                        this.errors = error.response.data.errors;
                    } else
                    {
                        this.toastError(error.response.data.message);
                    }
                });
        },

        // Mensajes TOAST
        toastError(mensaje) {
            Toast.fire({
                icon: "error",
                title: mensaje,
            });
        },

        toastSuccess(mensaje) {
            Toast.fire({
                icon: "success",
                title: mensaje,
            });
        },

        handleFileUpload() {
            this.archivo = this.$refs.txtArchivo.files[0];
        },
    }
}
</script>

<style scoped>

</style>
