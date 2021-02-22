<template>
    <div class="container">
        <v-row>
            <v-col cols="12" class="pb-0">
                <h4>Migración de tarifario</h4>
                <hr class="mb-1 pb-1">
                <div class="alert alert-info pb-0">
                    La opción migración de tarifario te permitirá actualizar los precios y migrar nuevos productos al tarifario.
                    <ul>
                        <li>Cuando se trata únicamente de actualizar precios, se debe consignar que producto/plan se desea actualizar.</li>
                        <li>
                            Cuando se trata de un nuevo producto, por defecto el sistema asume que es precio particular. En ese sentido,
                            debe indicar a qué planes es replicado el precio. Los planes que no son replicados asumirán precio cero.
                            <br>
                            <strong>Nota: </strong>Se recomienda marca precio es cero cuando se trata de nuevos productos.
                        </li>
                    </ul>
                </div>
            </v-col>
        </v-row>

        <div class="row">
            <div class="col-12 col-md-6">
                <h5 class="mt-2">OPCIONES</h5>
                <hr class="mt-0">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="true" v-model="crear_registro" id="chkCrearRegistro">
                    <label class="form-check-label" for="chkCrearRegistro">
                        Crear nuevos ítems si no son identificados por código
                    </label>
                </div>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="true" v-model="reemplazar_des" id="chkReemplazarDescripcion">
                    <label class="form-check-label" for="chkReemplazarDescripcion">
                        Reemplazar descripciones (ítems identificados por código)
                    </label>
                </div>

                <h5 class="mt-2">PRODUCTO / PLAN</h5>
                <hr class="mt-0">

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="true" v-model="precio_cero" id="chkPrecioCero">
                    <label class="form-check-label" for="chkPrecioCero">
                        Si el precio es cero, permitir Precio = 0
                    </label>
                </div>

                <p>Seleccione productos planes a crear / reemplazar precios:</p>

                <div class="form-check">
                    <input class="form-check-input" type="checkbox" value="true" v-model="seleccionar_todo_precio" id="chkSeleccionarTodoPrecio">
                    <label class="form-check-label" for="chkSeleccionarTodoPrecio">
                        {{ labelSeleccionarTodoPrecio }}
                    </label>
                </div>

                <div class="form-check" v-for="(item, i) in tiposFinanciamientoShow" :key="i">
                    <input class="form-check-input" type="checkbox" :value="item.IdTipoFinanciamiento" v-model="tiposFinanciamientoPrecio" :id="item.IdTipoFinanciamiento" :disabled="item.IdTipoFinanciamiento == 1 && crear_registro">
                    <label class="form-check-label" :for="item.IdTipoFinanciamiento">
                        {{ item.IdTipoFinanciamiento }} = {{ item.Descripcion }}
                    </label>
                </div>

            </div>

            <div class="col-12 col-md-6">
                <h5 class="mt-2">SUBIR ARCHIVO</h5>
                <div class="form-group">
                    <label class="" for="txtArchivo">Subir archivo tarifario: </label>
                    <input type="file" class="form-control" id="txtArchivo" name="txtArchivo">
                </div>

                <button class="btn btn-primary btn-block" @click="migrar">COMENZAR MIGRACIÓN</button>

            </div>
        </div>



    </div>
</template>

<script>
export default {
    name: "MigracionTarifario",
    data: () => ({
        crear_registro: false,
        reemplazar_des: false,
        precio_cero: false,
        seleccionar_todo_precio: false,
        tiposFinanciamientoShow: [],
        tiposFinanciamientoPrecio: []
    }),
    created() {
        this.getTiposFinanciamiento();
    },
    computed: {
        labelSeleccionarTodoPrecio() {
            return (this.seleccionar_todo_precio)?"Desmarcar todo":"Seleccionar todo";
        },
    },
    watch: {
        seleccionar_todo_precio(valor) {
            if (valor) {
                this.tiposFinanciamientoPrecio = this.tiposFinanciamientoShow.map(a => a.IdTipoFinanciamiento);
            } else {
                this.tiposFinanciamientoPrecio = (this.crear_registro)?[1]:[];
            }
        },
        crear_registro(valor) {
            if(valor) {
                this.tiposFinanciamientoPrecio.push(1);
            }
        }
    },
    methods: {
        getTiposFinanciamiento()
        {
            let url = '/api/configuracion/tipos-financiamiento/select';
            axios.post(url, {tipo: 'catalogo-servicio'})
                .then(({data}) => {
                this.tiposFinanciamientoShow = data;
            });
        },
        migrar()
        {
            if(this.tiposFinanciamientoPrecio.length <= 0) {
                this.toastError("Debe indicar al menos un tipo de producto/plan");
                return;
            }

            this.toastSuccess("Migración realizada satisfactoriamente");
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
        }
    }
}
</script>

<style scoped>

</style>
