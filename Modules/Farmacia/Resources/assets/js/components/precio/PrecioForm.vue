<template>
    <CDataForm dialogWidth="40rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit">
        <template #title.prepend>
            <span class="headline">
                <v-icon left> {{ icon }} </v-icon> {{ title }}
            </span>
        </template>
        <template v-slot:body>
            <v-row dense>
                <v-col cols="12" v-if="action === 'create'">
                    <v-select :loading="loadingMeta" :items="meta.tipos" v-model="form.idTipoSalidaBienInsumo"
                        hide-details="auto" :error="form.errors.has('idTipoSalidaBienInsumo')"
                        :error-messages="form.errors.get('idTipoSalidaBienInsumo')" label="Tipo Insumo" dense outlined>
                    </v-select>
                </v-col>
                <v-col cols="12" v-if="action === 'create'">


                    <!-- <v-autocomplete style="width: 100%;" label="Catálogo Insumos" v-model="form.idProducto"
                    :items="items" item-text="Nombre" item-value="Nombre" return-object :filter="customFilter"
                    @keyup.enter="querySearch($event.target.value)">
                    </v-autocomplete> -->

                    <!-- <v-autocomplete style="width: 100%;" label="Catálogo Insumos" v-model="form.idProducto"
                        :items="items" item-text="NombreCodigo" item-value="NombreCodigo" return-object
                        :filter="customFilter" @keyup.enter="querySearch($event.target.value)">
                    </v-autocomplete> -->
                    <v-autocomplete
    style="width: 100%;" 
    label="Catálogo Insumos"
    v-model="form.idProducto"
    :items="items"
    item-text="NombreCodigo"
    item-value="NombreCodigo"
    return-object
    :filter="customFilter"
    @change="onSelectItem"
    @keyup.enter="querySearch($event.target.value)"
>
</v-autocomplete>
                </v-col>
                <v-col cols="12" v-if="action === 'read'">
                    <v-text-field label="Tipo Insumo" hide-details="auto" dense outlined clearable maxlength="11"
                        v-model="form.tipo" :readonly="readonly" :loading="form.busy" disabled @change="calcular"
                        :error-messages="form.errors.get('tipo')">
                    </v-text-field>
                </v-col>
                <v-col cols="12" v-if="action === 'read'">
                    <v-text-field label="Nombre" hide-details="auto" dense outlined clearable maxlength="11"
                        v-model="form.Nombre" :readonly="readonly" :loading="form.busy" disabled @change="calcular"
                        :error-messages="form.errors.get('Nombre')">
                    </v-text-field>
                </v-col>
                <v-col cols="6">
                    <v-text-field label="Precio Compra" hide-details="auto" dense outlined clearable maxlength="11"
                        v-model="form.PrecioCompra" :readonly="readonly" :loading="form.busy" @change="calcular"
                        type="number" :error-messages="form.errors.get('PrecioCompra')">
                    </v-text-field>
                </v-col>
                <v-col cols="6">
                    <v-text-field label="Precio Distribución" hide-details="auto" dense outlined clearable
                        maxlength="11" v-model="form.PrecioDistribucion" :readonly="readonly" :loading="form.busy"
                        disabled :error-messages="form.errors.get('PrecioDistribucion')">
                    </v-text-field>
                </v-col>
                <v-col cols="6">
                    <v-text-field label="Precio Venta" hide-details="auto" dense outlined clearable maxlength="11"
                        v-model="form.PrecioVenta" :readonly="readonly" :loading="form.busy" disabled
                        :error-messages="form.errors.get('PrecioVenta')">
                    </v-text-field>
                </v-col>
                <v-col cols="6">
                    <v-text-field label="Precio Donación" hide-details="auto" dense outlined clearable maxlength="11"
                        v-model="form.PrecioDonacion" :readonly="readonly" :loading="form.busy" disabled
                        :error-messages="form.errors.get('PrecioDonacion')">
                    </v-text-field>
                </v-col>
            </v-row>
        </template>
    </CDataForm>
</template>

<script>
import { mapActions } from "vuex";
import CatalogoBienesInsumosField from './CatalogoBienesInsumosField.vue'
import BuscarMedicamento from './BuscarMedicamento.vue'

export default {
    components: {
        CatalogoBienesInsumosField,
        BuscarMedicamento,
    },
    data: () => ({
        tab: 'tab-1',
        title: "FORMULARIO PRECIOS HISTÓRICOS",
        icon: "mdi-cash",
        dialog: false,
        action: "create",
        apiUrl: "/farmacia/precio",
        loading: false,
        loadingForm: false,
        srv_id: null,
        selectedItem: null,
        search: null,
        items: [
            // { Codigo: '123', Nombre: 'Producto A' },
            // { Codigo: '456', Nombre: 'Producto B' },


        ],
        searchInput: '',
        // meta: [],
        form: new Form({
            Codigo: null,
            Nombre: null,
            PrecioCompra: null,
            idTipoSalidaBienInsumo: null,
            PrecioDonacion: null,
            PrecioVenta: null,
            PrecioDistribucion: null,
            IdProducto: null,
            idProducto: null,
            tipo: null
            // CatalogoBienesInsumosField: []
        }),
        meta: {
            //TipoSubsector: [],
            tipos: [],

        },
        loadingMeta: false,
        loadedMeta: false,
        action: null,
    }),
    computed: {
        icon() {
            return this.action === 'create' ? 'mdi-file-plus' : 'mdi-pencil';
        },
        readonly() {
            return this.action === 'read' || this.action === 'delete';
        },
        isCreate() {
            return this.action === 'create';
        },
    },
    created() {
        this.getMeta()
    },
    mounted() {
        this.getMeta();
    },
    methods: {
        ...mapActions({
            fetchCommon: "farmacia/maestras/FETCH_TO_COMMON",
        }),
        customFilter(item, queryText, itemText) {
            console.log("a",queryText);
            const query = queryText.toLowerCase();


   
            // Filtra si coincide con el nombre o el código
            return item.Nombre.toLowerCase().includes(query) || item.Codigo.toLowerCase().includes(query);
        },
        onSelectItem(selectedItem) {
    if (selectedItem) {
        console.log("Seleccionado:", selectedItem);
        this.form.idProducto = selectedItem; // Mantiene el insumo seleccionado
    }
},
        // formatDecimal(value) {
        //     // Permite solo números, el punto decimal y hasta cuatro decimales
        //     const formattedValue = value.replace(/[^0-9.]/g, '') // Elimina caracteres no numéricos
        //                                .replace(/(\..*)\./g, '$1') // Elimina puntos adicionales
        //                                .replace(/^(\d+)\.(\d{4}).*/, '$1.$2'); // Limita a 4 decimales
        //     this.form.PrecioCompra = formattedValue;
        // },
        // async querySearch(search) {
        //     // console.log(search)
        //     console.log("Buscando:", search)
        //     let idTipoSalidaBienInsumo = this.form.idTipoSalidaBienInsumo
        //     if (!idTipoSalidaBienInsumo) {
        //         this.$toast('error', "Por favor seleccione tipo de salida del bien insumo");

        //     }
        //     if (!search) return; // Evita hacer la búsqueda si search está vacío
        //     this.loading = true;
        //     try {
        //         const response = await axios.get(`/farmacia/buscar-catalago?query=${search}&idsalidainsumo=${idTipoSalidaBienInsumo}`);
        //         // this.items = response.data;
        //         this.items = response.data;  // Asegúrate de que items sea un array

        //     } catch (error) {
        //         console.error("Error al cargar los datos:", error);
        //     } finally {
        //         this.loading = false;
        //     }
        // },
        async querySearch(search) {
            console.log("Buscando:", search);

            let idTipoSalidaBienInsumo = this.form.idTipoSalidaBienInsumo;

            if (!idTipoSalidaBienInsumo) {
                this.$toast('error', "Por favor seleccione tipo de salida del bien insumo");
                return;
            }

            if (!search || search.trim() === "") {
                return;
            }

            this.loading = true;

            try {
                const response = await axios.get(`/farmacia/buscar-catalago`, {
                    params: {
                        query: search.trim(),
                        idsalidainsumo: idTipoSalidaBienInsumo
                    }
                });

                if (Array.isArray(response.data)) {
                    this.items = response.data;

                    // Verifica si el producto seleccionado sigue en la lista
                    const seleccionado = this.items.find(item => item.NombreCodigo === this.form.idProducto.NombreCodigo);
                    if (!seleccionado) {
                        this.form.idProducto = null; // Solo lo limpia si ya no está en la lista
                    }
                } else {
                    console.error("Respuesta inesperada:", response.data);
                    this.items = [];
                }
            } catch (error) {
                console.error("Error al cargar los datos:", error);
               // this.$toast('error', "Error al buscar en el catálogo.");
            } finally {
                this.loading = false;
            }
        },


        // calcular() {
        //     let bien_insumo = this.form.idTipoSalidaBienInsumo
        //     let catalogo = this.form.idProducto
        //     console.log(bien_insumo, 'bien_insumo');
        //     console.log(catalogo, 'catalogo');
        //     console.log(this.form.idProducto);  // Para verificar que los datos se cargan correctamente

        //     if (!bien_insumo) {
        //         this.form.PrecioCompra = "";
        //         this.$toast('error', "Por favor seleccione el bien de insumo");
        //         return;
        //     }
        //     if (!catalogo) {
        //         this.form.PrecioCompra = ""; // Limpia el PrecioCompra
        //         this.$toast('error', "Por favor seleccione un Producto del Catálogo");
        //         return; // Detiene la ejecución si no se selecciona catalogo
        //     }

        //     switch (bien_insumo) {
        //         case 2:
        //             let precioC = parseFloat(this.form.PrecioCompra);  // Asegúrate de convertirlo a número
        //             let precioD = precioC + (precioC * 0.125);  // Realiza el cálculo
        //             this.form.PrecioDistribucion = precioD.toFixed(4);  // Redondea a 2 decimales

        //             this.form.PrecioDonacion = parseFloat(0.0000).toFixed(4)
        //             // this.form.PrecioVenta= parseFloat(this.form.PrecioCompra + (this.form.PrecioCompra *0.125)).toFixed(2)
        //             // let precioV = precioD + (precioD * 0.125);
        //             // this.form.PrecioVenta = precioV.toFixed(2);
        //             let precioVentaIns = precioDi + (precioDi * 0.125);
        //             this.form.PrecioVenta = this.form.PrecioDistribucion;
        //             break;
        //         case 3:
        //             let precioCo = parseFloat(this.form.PrecioCompra);  // Asegúrate de convertirlo a número
        //             let precioDi = precioCo + (precioCo * 0.125);  // Realiza el cálculo
        //             this.form.PrecioDistribucion = precioDi.toFixed(4);  // Redondea a 2 decimales
        //             this.form.PrecioDonacion = parseFloat(0.0000).toFixed(4)
        //             // this.form.PrecioVenta= parseFloat(this.form.PrecioCompra + (this.form.PrecioCompra *0.125)).toFixed(2)
        //             let precioVe = precioDi + (precioDi * 0.125);
        //             this.form.PrecioVenta = precioVe.toFixed(4);
        //             break;
        //         case 4:
        //             // let precioCom = parseFloat(this.form.PrecioCompra);  // Asegúrate de convertirlo a número
        //             // let precioDis = precioCom + (precioCom * 0.125);  // Realiza el cálculo
        //             // this.form.PrecioDistribucion = precioDis.toFixed(2);  // Redondea a 2 decimales
        //             this.form.PrecioDistribucion = this.form.PrecioCompra;

        //             // this.form.PrecioDonacion= parseFloat(0.0000).toFixed(2)
        //             this.form.PrecioDonacion = this.form.PrecioCompra;

        //             // this.form.PrecioVenta= parseFloat(this.form.PrecioCompra + (this.form.PrecioCompra *0.125)).toFixed(2)
        //             // let precioVen = precioDis + (precioDis * 0.125);
        //             // this.form.PrecioVenta = precioVen.toFixed(2);
        //             this.form.PrecioVenta = this.form.PrecioCompra;
        //             break;

        //         case 1:
        //             let precioCompra = parseFloat(this.form.PrecioCompra);  // Asegúrate de convertirlo a número
        //             let precioDistribucion = precioCompra + (precioCompra * 0.125);  // Realiza el cálculo
        //             this.form.PrecioDistribucion = precioDistribucion;  // Redondea a 2 decimales
        //             this.form.PrecioDonacion = parseFloat(0.0000).toFixed(4)
        //             // this.form.PrecioVenta= parseFloat(this.form.PrecioCompra + (this.form.PrecioCompra *0.125)).toFixed(2)
        //             let precioVent = precioCompra + (precioCompra * 0.25);
        //             this.form.PrecioVenta = precioVent;
        //             break;
        //         default:
        //             break;
        //     }
        // },
        calcular() {
            let bien_insumo = this.form.idTipoSalidaBienInsumo
            let catalogo = this.form.idProducto
            console.log(bien_insumo, 'bien_insumo');
            console.log(catalogo, 'catalogo');
            console.log(this.form.idProducto);  // Para verificar que los datos se cargan correctamente

            if (!bien_insumo) {
                this.form.PrecioCompra = "";
                this.$toast('error', "Por favor seleccione el bien de insumo");
                return;
            }
            if (!catalogo) {
                this.form.PrecioCompra = ""; // Limpia el PrecioCompra
                this.$toast('error', "Por favor seleccione un Producto del Catálogo");
                return; // Detiene la ejecución si no se selecciona catalogo
            }

            switch (bien_insumo) {
                case 2:
                console.log(bien_insumo, 'Intervencion Sanitaria');
                    let precioCompraInter = parseFloat(this.form.PrecioCompra);  // Asegúrate de convertirlo a número
                    let precioDistribucionInter = precioCompraInter + (precioCompraInter * 0.125);  // Realiza el cálculo
                    this.form.PrecioDistribucion = precioDistribucionInter;  // Redondea a 2 decimales
                    this.form.PrecioDonacion = parseFloat(0.0000).toFixed(4)
                    let precioVentaInter= precioCompraInter + (precioCompraInter * 0.25);
                    this.form.PrecioVenta = precioVentaInter;
                    break;
                case 3:
                console.log(bien_insumo, 'Venta Insanitaria');
                    let precioCompraIns = parseFloat(this.form.PrecioCompra);  // Asegúrate de convertirlo a número
                    let precioDistribucionIns = precioCompraIns + (precioCompraIns * 0.125);  // Realiza el cálculo
                    this.form.PrecioDistribucion = precioDistribucionIns;  // Redondea a 2 decimales
                    this.form.PrecioDonacion = parseFloat(0.0000).toFixed(4)
                    let precioVentaIn = precioCompraIns + (precioCompraIns * 0.25);
                    this.form.PrecioVenta = precioVentaIn;
                    break;
                case 4:
                    console.log(bien_insumo, 'Donaciones');
                    let precioCompraDo = parseFloat(this.form.PrecioCompra);  // Asegúrate de convertirlo a número
                    let precioDistribucionDo = precioCompraDo + (precioCompraDo * 0.125);  // Realiza el cálculo
                    this.form.PrecioDistribucion = precioDistribucionDo;  // Redondea a 2 decimales
                    this.form.PrecioDonacion = parseFloat(0.0000).toFixed(4)
                    let precioVentaDo = precioCompraDo + (precioCompraDo * 0.25);
                    this.form.PrecioVenta = precioVentaDo;

                 
                    break;

                case 1:
                    console.log(bien_insumo, 'venta');
                    let precioCompra = parseFloat(this.form.PrecioCompra);  // Asegúrate de convertirlo a número
                    let precioDistribucion = precioCompra + (precioCompra * 0.125);  // Realiza el cálculo
                    this.form.PrecioDistribucion = precioDistribucion;  // Redondea a 2 decimales
                    this.form.PrecioDonacion = parseFloat(0.0000).toFixed(4)
                    let precioVent = precioCompra + (precioCompra * 0.25);
                    this.form.PrecioVenta = precioVent;
                    break;
                default:
                    break;
            }
        },
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
            this.form.IdAlmacen = this.idFarmVentaDefault;
        },
        openForm(action = 'create', data) {
            this.action = action;
            this.dialog = true;

            if (data) {
                console.log('Datos recibidos:', data);  // Verifica qué datos se están recibiendo
                this.form.fillMatch(data);
                this.find(data.idProducto);
                this.form.idProducto = data.idProducto;
                this.form.idTipoSalidaBienInsumo = data.idTipoSalidaBienInsumo;
                this.form.Nombre =data.Nombre;
                this.form.Codigo = data.Codigo;
                console.log('Formulario después de asignar idProducto e idTipoSalidaBienInsumo:', this.form);

            }
        
        },
        closeForm() {
            this.clearForm();
            this.dialog = false;
            this.tab = 'tab-1';
        },
        clearCatalogo() {
            this.form.Codigo = null;
            this.form.IdProducto = null;
        },
        handleCatalogo(item) {
            this.form.IdProducto = item.IdProducto;
            this.form.Codigo = item.Codigo;
            this.form.Nombre = item.Nombre;
        },
        async searchCatalogo() {
            if (this.isNull(this.form.Codigo) || this.$refs.catalogoFieldRef.searched) return;
            this.clearPaciente();
            await this.$refs.catalogoFieldRef.search()
        },
        selectItem(itemIndex) {
            console.log('itemIndex--->', itemIndex)
            console.log('this.selectedItem--->', this.selectedItem)
            if (itemIndex === this.selectedItem) {
                // Deseleccionar el ítem
                this.selectedItem = null;
                this.form.idTipoSalidaBienInsumo = "";
                this.form.Nombre = "";
            } else {
                // Seleccionar el ítem
                this.selectedItem = itemIndex;
                console.log("Datos del ítem seleccionado:", itemIndex);

                this.form.idTipoSalidaBienInsumo = itemIndex.tipoSalida;
                this.form.Nombre = itemIndex.Nombre;
                // this.form.DetallesProductos = [];
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true;
                const params = { service: "getMetaSelectFormInsumos" };
                const { data } = await this.form.get("/farmacia/common", { params });

                // Asignar los datos recibidos a meta.tipos
                this.meta.tipos = data.tipos || [];  // Asegúrate de que 'data.tipos' existe y tiene datos
                console.log(this.meta.tipos);  // Para verificar que los datos se cargan correctamente

                this.loadedMeta = true;
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loadingMeta = false;
            }
        },


        async submit() {
            try {
                if (this.action === 'delete' && !confirm("¿Está seguro de eliminar este registro?"))
                    return;
                if (this.action === 'create') {
                    let { data } = await this.form.post(this.apiUrl);
                    this.$emit("event:success", data);
                } else if (this.action === 'delete') {
                    let { data } = await this.form.delete(this.apiUrl + '/' + this.form.IdAlmacen);
                    this.$emit("event:success", data);
                } else {
                    let { data } = await this.form.put(this.apiUrl + '/' + this.form.IdAlmacen);
                    this.$emit("event:success", data);
                }
                this.$toast('success', "Operación realizada con éxito");
                this.closeForm();
            }
            catch (error) {
                this.$toast2('error', error);
            }
        },
        async getResources() {
            let { data } = await this.fetchCommon('getMetaDependenciaForm');
            this.meta = data;
        },
    },
}
</script>
<style scoped>
.rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
}

.pt-0-fix>>>.v-input__prepend-outer {
    margin-top: 0px !important;
}

.fix-check-lbl>>>label {
    margin-bottom: 20px !important;
}

.custom-checkbox>>>label {
    margin-bottom: 0 !important;
}

.custom-radio>>>label {
    margin-bottom: 0 !important;
}

.custom-label {
    margin-left: 30px;
    margin-top: 8px;
    font-size: 16px;
    display: block;
}
</style>
