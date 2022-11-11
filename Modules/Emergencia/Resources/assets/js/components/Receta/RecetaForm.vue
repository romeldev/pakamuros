<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ _title }}

                <v-btn icon small @click="openBuscarMedicamento()" v-if="_esFarmacia" color="red">
                    <v-icon small>mdi-plus</v-icon>
                </v-btn>
                <v-btn icon small @click="openBuscarProcedimiento()" v-else>
                    <v-icon small>mdi-plus</v-icon>
                </v-btn>
                <v-btn icon small @click="openBuscarPaquetes()" v-if="_showAddPack">
                    <v-icon small>mdi-package</v-icon>
                </v-btn>

                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-card outlined>
                    <pre>{{ _cabecera }}</pre>
                </v-card>

                <!-- detalles -->
                <v-data-table
                    :headers="_headers"
                    :items="form.detalles"
                    hide-default-footer
                    disable-filtering
                    disable-pagination
                    disable-sort
                    mobile-breakpoint="0"
                >
                    <template v-slot:[`item.index`]="{ index }" >
                        {{index + 1}}
                    </template>

                    <!-- Hay -->
                    <template v-slot:[`item.Hay`]="{ item }" >
                        <input type="checkbox" v-model="item.Hay" tabindex="-1">
                    </template>

                    <!-- IdDiagnostico -->
                    <template v-slot:[`item.IdDiagnostico`]="{ item, index }" >
                        <select
                            v-model="item.IdDiagnostico"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`detalles.${index}.IdDiagnostico`)
                            }"
                            :title="form.errors.get(`detalles.${index}.IdDiagnostico`) || '' "
                        >
                            <option :value="null">Select</option>
                            <option
                                v-for="(x, key) in diagnosticos"
                                :key="key"
                                :value="x.IdDiagnostico"
                                v-html="x.Codigo"
                                :title="x.Diagnostico"
                            ></option>
                        </select>
                    </template>

                    <!-- Cantidad -->
                    <template v-slot:[`item.Cantidad`]="{ item, index }">
                        <input type="number"
                            v-model="item.Cantidad"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`detalles.${index}.Cantidad`)
                            }"
                            :title="form.errors.get(`detalles.${index}.Cantidad`) || '' "
                        >
                    </template>

                    <!-- Observaciones / Frecuencia -->
                    <template v-slot:[`item.Observaciones`]="{ item, index }">
                        <textarea rows="1"
                            v-model="item.Observaciones"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`detalles.${index}.Observaciones`)
                            }"
                            placeholder="..."
                        />
                    </template>

                    <!-- IdDosis -->
                    <template v-slot:[`item.IdDosis`]="{ item, index }">
                        <select
                            v-model="item.IdDosis"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`detalles.${index}.IdDosis`)
                            }"
                        >
                            <option :value="null">Select</option>
                            <option
                                v-for="(x, key) in meta.dosis"
                                :key="key"
                                :value="x.value"
                                v-html="x.text"
                            ></option>
                        </select>
                    </template>

                    <!-- IdVia -->
                    <template v-slot:[`item.IdVia`]="{ item, index }">
                        <select
                            v-model="item.IdVia"
                            :class="{
                                'input-cell': true,
                                'input-invalid': form.errors.has(`detalles.${index}.IdVia`)
                            }"
                        >
                            <option :value="null">Select</option>
                            <option
                                v-for="(x, key) in meta.vias"
                                :key="key"
                                :value="x.value"
                                v-html="x.text"
                            ></option>
                        </select>
                    </template>

                    <template v-slot:[`item.actions`]="{ item, index }" >
                        <v-btn @click="removeItem(item, index )" icon small tabindex="-1">
                            <v-icon small>mdi-delete</v-icon>
                        </v-btn>
                    </template>

                </v-data-table>
                <ErrorMessage
                    v-if="form.errors.has('detalles')"
                    :message="form.errors.get('detalles')"
                />

                <!-- paquetes -->
                <v-data-table dense class="mt-3"
                    :headers="paqueteHeaders"
                    :items="paquetes"
                    hide-default-footer
                    disable-filtering
                    disable-pagination
                    disable-sort
                    mobile-breakpoint="0"
                >
                    <template v-slot:[`item.IdPuntoCarga`]="{ index }" >
                        {{ index }}
                    </template>
                    <template v-slot:[`item.actions`]="{ item, index }" >
                        <v-btn @click="removePack(item, index)" icon small tabindex="-1">
                            <v-icon small>mdi-delete</v-icon>
                        </v-btn>
                    </template>
                </v-data-table>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                >Eliminar</v-btn>
                <v-btn color="primary"
                    @click="confirmSave()"
                    v-if="action=='create'"
                    :loading="saving"
                >Crear</v-btn>
                <v-btn color="success"
                    @click="confirmSave()"
                    v-if="action=='edit'"
                    :loading="saving"
                >Actualizar</v-btn>
            </v-card-actions>
        </v-card>

        <v-dialog v-model="dialogExtraRecetas" width="480" scrollable persistent>
            <v-card>
                <v-card-title>
                    Recetas Extras
                </v-card-title>
                <v-card-text>
                    <v-data-table dense
                        :headers="extraRecetaHeaders"
                        :items="extraRecetas"
                        hide-default-footer
                        disable-filtering
                        disable-pagination
                        disable-sort
                        mobile-breakpoint="0"
                    >
                        <template v-slot:[`item.IdPunto`]="{ item }" >
                            {{getPuntoTitle(item.IdPunto)}}
                        </template>
                        <template v-slot:[`item.Generar`]="{ item }" >
                            <input type="checkbox" v-model="item.Generar" tabindex="-1">
                        </template>
                    </v-data-table>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn text @click="dialogExtraRecetas=false">Cancelar</v-btn>
                    <v-btn text color="success" @click="onSubmit()">Aceptar</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>

        <BuscarMedicamento ref="BuscarMedicamento" @click:agregar="handleBuscarMedicamento" />
        <BuscarProcedimiento ref="BuscarProcedimiento" @click:agregar="handleBuscarProcedimiento" />
        <BuscarPaquetes ref="BuscarPaquetes" @click:select="handleBuscarPaquetes" />
    </v-dialog>
</template>

<script>
export default {
    props: {
        IdAtencion: { type: Number },
        IdCuenta: { type: Number },
        diagnosticos: { type: Array, default: () => [] },
        IdMedico: { type: Number },
        IdServicio: { type: Number },
        IdTipoFinanciamiento: { type: Number },
        puntosCarga: { type: Array, default: () => [] },
    },

    data() {
        return {
            icon: 'mdi-file-document-outline',
            title: 'PROCEDIMIENTO',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,

            form: new Form({
                IdReceta: null,
                Fecha: null,
                IdPunto: null,
                IdCuenta: null,
                IdServicio: null,
                IdMedico: null,
                IdEstado: 1,
                detalles: [],
            }),

            meta: {
                vias: [],
                dosis: [],
            },
            metaLoaded: false,

            index: null,
            action: null,

            IdPuntoCarga: null,

            paquetes: [],
            
            paqueteHeaders: [
                { value: 'Codigo', text: ' CODIGO' },
                { value: 'Descripcion', text: 'PAQUETE' },
                { value: 'actions', text: '', width: '80', align: 'center' },
            ],

            extraRecetas: [],
            dialogExtraRecetas: false,
            extraRecetaHeaders: [
                { value: 'IdPunto', text: 'RECETA' },
                { value: 'Generar', text: 'GENERAR', align: 'center' },
            ]
        }
    },

    computed: {

        punto() {
            return this.puntosCarga.find(x => x.value == this.form.IdPunto) || {}
        },

        _title() {
            return this.punto.text
        },

        _esFarmacia() {
            return this.form.IdPunto==5
        },

        _showAddPack() {
            return this.punto.hasPack
        },

        _cabecera() {
            return {
                'IdReceta': this.form.IdReceta,
                'IdPunto': this.form.IdPunto,
                'IdCuenta': this.form.IdCuenta,
                'IdServicio': this.form.IdServicio || 'NULL',
                'IdMedico': this.form.IdMedico || 'NULL',
            }
        },

        _headers() {
            if( this.form.IdPunto==5){ // Farmacia
                return [
                    { value: 'Nombre', text: ' NOMBRE' },
                    { value: 'IdDiagnostico', text: 'DX', width: '100', align: 'center' },
                    { value: 'Cantidad', text: 'CANT', width: '80', align: 'center' },
                    { value: 'Hay', text: 'HAY', width: '30', align: 'center' }, //Hay haySaldo
                    { value: 'IdDosis', text: 'DOSIS', width: '80' },
                    { value: 'IdVia', text: 'VIA', width: '130', align: 'center'  },
                    { value: 'Observaciones', text: 'FRECUENCIA', width: '200', align: 'center' },
                    { value: 'actions', text: '', width: '50', align: 'center'  },
                ]
            }else if( this.form.IdPunto==0){// Otros
                return [
                    { value: 'Nombre', text: ' NOMBRE' },
                    { value: 'Cantidad', text: 'CANT', width: '80', align: 'center' },
                    { value: 'Observaciones', text: 'OBS', width: '200', align: 'center' },
                    { value: 'actions', text: '', width: '50', align: 'center'  },
                ]
            }else {
                return [
                    { value: 'Nombre', text: ' NOMBRE' },
                    { value: 'IdDiagnostico', text: 'DX', width: '100', align: 'center' },
                    { value: 'Cantidad', text: 'CANT', width: '80', align: 'center' },
                    { value: 'Hay', text: 'HAY', width: '30', align: 'center' }, //Hay Cpt
                    { value: 'Observaciones', text: 'OBS', width: '200', align: 'center' },
                    { value: 'actions', text: '', width: '50', align: 'center' },
                ]
            }
        }
    },

    methods: {
        getPuntoTitle(IdPunto)
        {
            const punto =  this.puntosCarga.find(x => x.value == this.form.IdPunto)
            return punto? punto.text: 'Uknown'
        },

        confirmSave() {
            // mostrar las recetas extras que se van a generar
            this.extraRecetas = []
            this.paquetes.forEach(paquete => {
                paquete.items.forEach(item => {
                    if(item.IdPuntoCarga!=this.form.IdPunto){
                        this.addItemExtraReceta(item)
                    }
                })
            })

            if(this.extraRecetas.length){
                this.dialogExtraRecetas = true
            }else{
                this.onSubmit()
            }
        },

        addItemExtraReceta(item) {
            let receta = this.extraRecetas.find(x => x.IdPunto==item.IdPuntoCarga)
            if(!receta){
                this.extraRecetas.push({
                    IdReceta: null,
                    Fecha: null,
                    IdPunto: item.IdPuntoCarga,
                    IdCuenta: this.form.IdCuenta,
                    IdServicio: this.form.IdServicio,
                    IdMedico: this.form.IdServicio,
                    IdEstado: 1,
                    Generar: true,
                    detalles: [item]
                })
            }else{
                console.log('receta ya existe agregar item')
                let foundItem = receta.detalles.find(x => x.IdProducto == item.IdProducto)
                if(!foundItem){
                    receta.detalles.push(item)
                }else{
                    foundItem.Cantidad += item.Cantidad
                }
            }
        },

        demoPaquetes(){
            return [
                {
                    "IdFactPaquete": 54,
                    "Codigo": "ATEIMA",
                    "Descripcion": "ATENCION INMEDIATA DEL RECIEN NACIDO NIÑA",
                    "IdTipoFinanciamiento": 1,
                    "TipoPaquete": 3,
                    "IdPuntoCarga": 5,
                    "Precio": 7.029999999999999,
                    "Importe": 9.7,
                    "items": [
                        {
                            "Codigo": "03576",
                            "Nombre": "FITOMENADIONA 1 mL 10 mg/mL INY",
                            "Importe": ".8100",
                            "Precio": ".8600",
                            "IdProducto": 816,
                            "IdPuntoCarga": 5,
                            "Cantidad": 1,
                            "SaldoActual": 598,
                            "Hay": true
                        },
                        {
                            "Codigo": "10554",
                            "Nombre": "CLAMP UMBILICAL DESCARTABLE   UNI",
                            "Importe": ".7500",
                            "Precio": "1.6400",
                            "IdProducto": 957,
                            "IdPuntoCarga": 5,
                            "Cantidad": 1,
                            "SaldoActual": 299,
                            "Hay": true
                        },
                        {
                            "Codigo": "11369",
                            "Nombre": "JERINGA DESCARTABLE 20 mL CON AGUJA 21 G X 1 1/2\"   UNI",
                            "Importe": ".8400",
                            "Precio": ".4400",
                            "IdProducto": 970,
                            "IdPuntoCarga": 5,
                            "Cantidad": 2,
                            "SaldoActual": 5904,
                            "Hay": true
                        },
                        {
                            "Codigo": "16571",
                            "Nombre": "GUANTE QUIRURGICO DESCARTABLE ESTERIL Nº 7 1/2 (PAR)   UNI",
                            "Importe": "1.7000",
                            "Precio": "1.1200",
                            "IdProducto": 1044,
                            "IdPuntoCarga": 5,
                            "Cantidad": 2,
                            "SaldoActual": 2771,
                            "Hay": true
                        },
                        {
                            "Codigo": "86900",
                            "Nombre": "TIPIFICACION DE SANGRE, ABO",
                            "Importe": "1.0000",
                            "Precio": "4.0100",
                            "IdProducto": 3841,
                            "IdPuntoCarga": 2,
                            "Cantidad": 1,
                            "Hay": true,
                            "SaldoActual": 0
                        },
                        {
                            "Codigo": "15288",
                            "Nombre": "BRAZALETE DE IDENTIFICACION PARA NI¥A (ROSADO)   UNI",
                            "Importe": ".5000",
                            "Precio": ".8100",
                            "IdProducto": 10496,
                            "IdPuntoCarga": 5,
                            "Cantidad": 1,
                            "SaldoActual": 6,
                            "Hay": true
                        },
                        {
                            "Codigo": "16597",
                            "Nombre": "HOJA DE BISTURI DESCARTABLE N§ 11   UNI",
                            "Importe": ".3000",
                            "Precio": ".2800",
                            "IdProducto": 11597,
                            "IdPuntoCarga": 5,
                            "Cantidad": 1,
                            "SaldoActual": 189,
                            "Hay": true
                        },
                        {
                            "Codigo": "16656",
                            "Nombre": "JERINGA DESCARTABLE 1 mL CON AGUJA 25 G X 5/8\"   UNI",
                            "Importe": ".4400",
                            "Precio": ".2900",
                            "IdProducto": 11649,
                            "IdPuntoCarga": 5,
                            "Cantidad": 2,
                            "SaldoActual": 4306,
                            "Hay": true
                        },
                        {
                            "Codigo": "20842",
                            "Nombre": "GASA FRACCIONADA ESTERIL 10 cm X 10 cm DE 8 PLIEGUES X 5 UNIDADES   UNI",
                            "Importe": "2.3600",
                            "Precio": 0,
                            "IdProducto": 15521,
                            "IdPuntoCarga": 5,
                            "Cantidad": 2,
                            "SaldoActual": 0,
                            "Hay": false
                        },
                        {
                            "Codigo": "86901",
                            "Nombre": "TIPIFICACION DE SANGRE; RH (D)",
                            "Importe": "1.0000",
                            "Precio": "2.6600",
                            "IdProducto": 50020,
                            "IdPuntoCarga": 2,
                            "Cantidad": 1,
                            "Hay": true,
                            "SaldoActual": 0
                        }
                    ]
                },
                {
                    "IdFactPaquete": 55,
                    "Codigo": "ATEIMO",
                    "Descripcion": "ATENCION INMEDIATA DEL RECIEN NACIDO NIÑO",
                    "IdTipoFinanciamiento": 1,
                    "TipoPaquete": 3,
                    "IdPuntoCarga": 5,
                    "Precio": 7.029999999999999,
                    "Importe": 9.7,
                    "items": [
                        {
                            "Codigo": "03576",
                            "Nombre": "FITOMENADIONA 1 mL 10 mg/mL INY",
                            "Importe": ".8100",
                            "Precio": ".8600",
                            "IdProducto": 816,
                            "IdPuntoCarga": 5,
                            "Cantidad": 1,
                            "SaldoActual": 598,
                            "Hay": true
                        },
                        {
                            "Codigo": "10554",
                            "Nombre": "CLAMP UMBILICAL DESCARTABLE   UNI",
                            "Importe": ".7500",
                            "Precio": "1.6400",
                            "IdProducto": 957,
                            "IdPuntoCarga": 5,
                            "Cantidad": 1,
                            "SaldoActual": 299,
                            "Hay": true
                        },
                        {
                            "Codigo": "11369",
                            "Nombre": "JERINGA DESCARTABLE 20 mL CON AGUJA 21 G X 1 1/2\"   UNI",
                            "Importe": ".8400",
                            "Precio": ".4400",
                            "IdProducto": 970,
                            "IdPuntoCarga": 5,
                            "Cantidad": 2,
                            "SaldoActual": 5904,
                            "Hay": true
                        },
                        {
                            "Codigo": "15287",
                            "Nombre": "BRAZALETE DE IDENTIFICACION PARA NIÑO (CELESTE)   UNI",
                            "Importe": ".5000",
                            "Precio": 0,
                            "IdProducto": 1037,
                            "IdPuntoCarga": 5,
                            "Cantidad": 1,
                            "SaldoActual": 0,
                            "Hay": false
                        },
                        {
                            "Codigo": "16571",
                            "Nombre": "GUANTE QUIRURGICO DESCARTABLE ESTERIL Nº 7 1/2 (PAR)   UNI",
                            "Importe": "1.7000",
                            "Precio": "1.1200",
                            "IdProducto": 1044,
                            "IdPuntoCarga": 5,
                            "Cantidad": 2,
                            "SaldoActual": 2771,
                            "Hay": true
                        },
                        {
                            "Codigo": "86900",
                            "Nombre": "TIPIFICACION DE SANGRE, ABO",
                            "Importe": "1.0000",
                            "Precio": "4.0100",
                            "IdProducto": 3841,
                            "IdPuntoCarga": 2,
                            "Cantidad": 1,
                            "Hay": true,
                            "SaldoActual": 0
                        },
                        {
                            "Codigo": "16597",
                            "Nombre": "HOJA DE BISTURI DESCARTABLE N§ 11   UNI",
                            "Importe": ".3000",
                            "Precio": ".2800",
                            "IdProducto": 11597,
                            "IdPuntoCarga": 5,
                            "Cantidad": 1,
                            "SaldoActual": 189,
                            "Hay": true
                        },
                        {
                            "Codigo": "16656",
                            "Nombre": "JERINGA DESCARTABLE 1 mL CON AGUJA 25 G X 5/8\"   UNI",
                            "Importe": ".4400",
                            "Precio": ".2900",
                            "IdProducto": 11649,
                            "IdPuntoCarga": 5,
                            "Cantidad": 2,
                            "SaldoActual": 4306,
                            "Hay": true
                        },
                        {
                            "Codigo": "20842",
                            "Nombre": "GASA FRACCIONADA ESTERIL 10 cm X 10 cm DE 8 PLIEGUES X 5 UNIDADES   UNI",
                            "Importe": "2.3600",
                            "Precio": 0,
                            "IdProducto": 15521,
                            "IdPuntoCarga": 5,
                            "Cantidad": 2,
                            "SaldoActual": 0,
                            "Hay": false
                        },
                        {
                            "Codigo": "86901",
                            "Nombre": "TIPIFICACION DE SANGRE; RH (D)",
                            "Importe": "1.0000",
                            "Precio": "2.6600",
                            "IdProducto": 50020,
                            "IdPuntoCarga": 2,
                            "Cantidad": 1,
                            "Hay": true,
                            "SaldoActual": 0
                        }
                    ]
                }
            ]
        },

        openBuscarMedicamento() {
            this.$refs.BuscarMedicamento.openForm()
        },

        openBuscarProcedimiento() {
            this.$refs.BuscarProcedimiento.openForm(
                this.form.IdPunto,
                this.form.IdCuenta,
            )
        },

        openBuscarPaquetes() {
            this.$refs.BuscarPaquetes.openForm(this.form.IdPunto)
        },

        async handleBuscarProcedimiento({ items }){
            // console.log('handleBuscarProcedimiento', items)
            const add = await this.addProcedimientos(items, this.form.IdPunto)
            add && this.$refs.BuscarProcedimiento.closeForm()
        },

        async handleBuscarMedicamento({ items }){
            // console.log('handleBuscarMedicamento', items)
            const add = await this.addMedicamentos(items, this.form.IdPunto)
            add && this.$refs.BuscarMedicamento.closeForm()
        },

        async handleBuscarPaquetes(data){
            // console.log('handleBuscarPaquetes', paquete)
            this.$refs.BuscarPaquetes.closeForm()
            let paquete = data.item
            // consultar precios y saldos
            const items = await this.cargarPreciosDinamic(this.IdTipoFinanciamiento, data.item.items)
            if( items =='error') return
            paquete.items = items

            if(this.addPack(paquete)){
                for(let item of items)
                {
                    item = JSON.parse(JSON.stringify(item))
                    if(item.IdPuntoCarga == this.form.IdPunto){
                        this.addItem(item)
                    }
                }
            }

            // console.log(this.form.detalles)
            // console.log(this.paquetes)
        },

        addPack(item) {
            const foundPack = this.paquetes.find(x => x.IdFactPaquete == item.IdFactPaquete)
            if(foundPack) {
                this.$toast('warning', 'El paquete ya fue agregado')
                return false
            }else{
                this.paquetes.push(item)
                return true
            }
        },

        removePack(paquete, index) {
            //eliminar/descontar los items del paquete que estan agregados al detalle
            paquete.items.forEach(item => {
                if(item.IdPuntoCarga==this.form.IdPunto) {
                    const indexDetalle = this.form.detalles.findIndex(x => x.IdProducto == item.IdProducto)
                    if(indexDetalle!==-1) {

                        const detalle = JSON.parse(JSON.stringify(this.form.detalles[indexDetalle]))

                        let cantidadTmp = detalle.Cantidad - item.Cantidad
                        if( cantidadTmp > 0) {
                            detalle.Cantidad = cantidadTmp
                            // console.log(`actualizar: ${detalle.Nombre}`)
                            this.form.detalles.splice(indexDetalle, 1, detalle)
                        }else{
                            // console.log(`eliminar: ${detalle.Nombre}`)
                            this.form.detalles.splice(indexDetalle, 1)
                        }
                    }
                }
            })
            this.paquetes.splice(index, 1)
        },

        addItem(item) {
            // console.log('addItem', item.Nombre)
            const detalleIndex = this.form.detalles.findIndex(x => x.IdProducto == item.IdProducto)
            if(detalleIndex==-1){
                //TODO: agregar valores por defecto si es farmacia
                if(item.IdPuntoCarga==5){
                    item.IdVia = 0
                    item.IdDosis = 0
                }
                item.IdDiagnostico = null
                this.form.detalles.push(item)
            }else{
                // console.log('aumentar cantidad', item.Nombre)
                this.form.detalles[detalleIndex].Cantidad += item.Cantidad
            }
        },

        removeItem(item, index) {
            this.form.detalles.splice(index, 1)
        },

        openForm({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.index = index
            this.action = action

            if(action!='create'){
                this.form.fill(item)
            }else{
                this.form.fill(item)
                // this.paquetes = this.demoPaquetes()
            }

            if(!this.metaLoaded){
                this.getMeta()
            }
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.action = null,
            this.item = null,
            this.index = null,
            this.dialog = false
            this.paquetes = []
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaRecetaForm', IdClasificacionDx: 2 }
                const {data} = await this.form.get('/emergencia/common', {params})
                this.meta = data
                console.log(this.meta)
                this.metaLoaded = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            this.dialogExtraRecetas = false

            try {
                this.saving = true
                this.form.clear()
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/recetas`: `/emergencia/recetas/${this.form.IdReceta}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Diagnostico Registrado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Diagnostico Actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Diagnostico Eliminado!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {
                if(error.response && error.response.status==422){
                    this.$toast('error', 'Complete toda la informacion requerida en la receta')
                }

                if(!error.response || error.response.status!=422){
                    this.$toast('error', error.message)
                }
            } finally {
                this.saving = false
            }
        },

        async cargarPreciosDinamic(IdTipoFinanciamiento, items) {
            try {
                const {data} = await axios.post('/buscar/medicamentos/precios-saldos-dinamic', { IdTipoFinanciamiento, items })
                return data.data
            } catch (error) {
                this.$toast('error', 'No se pudo consultar precios/saldos dinamicos')
                return 'error'
            } finally {
                this.loadingPrecios = false
            }
        },

        //no usado
        async cargarPrecios(IdTipoFinanciamiento, items, IdPuntoCarga) {
            const IdItems = items.map(x => x.IdProducto)

            try {
                this.loadingPrecios = true
                const params = {
                    IdTipoFinanciamiento,
                    IdItems,
                    IdPuntoCarga,
                }
                const {data} = await this.form.get('/buscar/medicamentos/precios-saldos', {params})

                const precios = data.precios
                const saldos = data.saldos

                items.map(item => {
                    let precioItem = precios.find(x => x.IdProducto==item.IdProducto)

                    const precio = precioItem? precioItem.PrecioUnitario: 0

                    let saldoActual = 0

                    let hay = (precio > 0)

                    if(IdPuntoCarga==5){
                        let itemSaldos = saldos.filter(x => x.IdProducto==item.IdProducto)
                        if(this.IdAlmacen) {
                            itemSaldos = itemSaldos.filter(x => x.idAlmacen==this.IdAlmacen)
                        }

                        saldoActual = itemSaldos.reduce( (a,b) => {
                            return a+ parseFloat(b.cantidad)
                        }, 0)

                        hay = saldoActual > 0

                        console.log({saldoActual})
                        console.log({hay})
                    }

                    item.Precio = precio
                    item.Hay = hay
                    item.saldoActual = saldoActual
                    return item
                })

                return true
            } catch (error) {
                this.$toast('error', 'No se pudo consultar precios/saldos')
                return false
            } finally {
                this.loadingPrecios = false
            }
        },
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;

        text-align-last:center !important;
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }
</style>
