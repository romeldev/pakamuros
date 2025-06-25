<template>
    <v-dialog
        v-model="dialog"
        width="1000"
        scrollable
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()" tabindex="-1">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="6">
                        <v-select dense outlined
                            :items="meta.periodos"
                            item-value="IdPeriodo"
                            label="Periodo"
                            :readonly="readonly"
                            v-model="form.IdPeriodo"
                            hide-details="auto"
                            :error="form.errors.has('IdPeriodo')"
                            :error-messages="form.errors.get('IdPeriodo')"
                            :loading="loadingMeta"
                        >
                            <template v-slot:selection="{item}">
                                {{ `${item.Anio} - ${item.DescripcionMes}` }}
                                <v-chip class="ml-3"
                                    v-if="item.FechaApertura!=null"
                                    x-small
                                    :color="item.FechaCierre? 'error': 'success'"
                                >
                                    {{ item.FechaCierre? 'Cerrado': 'Abierto' }}
                                </v-chip>
                            </template>
                            <template v-slot:item="{item}">
                                <v-list-item-content>
                                    <v-list-item-title>
                                        {{ `${item.Anio} - ${item.DescripcionMes}` }}
                                    </v-list-item-title>
                                </v-list-item-content>
                                <v-list-item-action>
                                    <v-chip
                                        v-if="item.FechaApertura!=null"
                                        x-small
                                        :color="item.FechaCierre? 'error': 'success'"
                                    >
                                        {{ item.FechaCierre? 'Cerrado': 'Abierto' }}
                                    </v-chip>
                                </v-list-item-action>
                            </template>
                        </v-select>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field
                            dense
                            outlined
                            label="Correlativo"
                            type="number"
                            placeholder="Automatico | Manual (ejm: 00005)"
                            v-model="form.Correlativo"
                            hide-details="auto"
                            :error="form.errors.has('Correlativo')"
                            :error-messages="form.errors.get('Correlativo')"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col>
                </v-row>
                <v-row>
                    <v-col cols="12" :sm="6" v-show="!readonly">
                        <SelectFuas
                            ref="SelectFuas"
                            :excludes="form.Fuas"
                            :readonly="readonly"
                            @onTransfer="onTransferFuas"
                        />
                    </v-col>
                    <v-col cols="12" :sm="readonly? 12: 6">
                        <PackageFuas
                            ref="PackageFuas"
                            :items="form.Fuas"
                            :readonly="readonly"
                            @onDelete="onDeleteFuas"
                        />
                        <error-message
                            class="ml-2 mt-1"
                            :message="form.errors.get('Fuas')"
                        />
                    </v-col>
                </v-row>
                <v-row>
                    <v-col cols="12">
                        <v-textarea
                            dense
                            outlined
                            rows="1"
                            label="Nota"
                            v-model="form.Nota"
                            hide-details="auto"
                            :error="form.errors.has('Nota')"
                            :error-messages="form.errors.get('Nota')"
                        ></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn
                    color="error"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action === 'delete'"
                    :disabled="loading"
                    >Eliminar</v-btn
                >
                <v-btn
                    color="success"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action === 'edit'"
                    :disabled="loading"
                    >Actualizar</v-btn
                >
                <v-btn
                    color="primary"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action === 'create'"
                    :disabled="loading"
                    >Guardar</v-btn
                >
            </v-card-actions>
        </v-card>

        <FuaForm ref="FuaForm" />
    </v-dialog>
</template>

<script>
import FuaForm from "../Fua/FuaForm.vue";
import SelectFuas from "./SelectFuas.vue";
import PackageFuas from "./PackageFuas.vue";
import { mapState } from "vuex";
export default {
    components: {
        FuaForm,
        SelectFuas,
        PackageFuas,
    },
    data() {
        return {
            tab: 0,
            icon: "mdi-package",
            title: "PAQUETE",
            dialog: false,
            saving: false,
            loading: false,
            apiResource: "/sis/v2/packages",
            loadingFuas: false,

            form: new Form({
                IdPaquete: null,
                IdPeriodo: null,
                Correlativo: null,
                Nota: null,
                Fuas: [],
            }),

            meta: {
                periodos: [],
            },
            loadingMeta: false,
            loadedMeta: false,

            action: "create",

            labelCorrelativo: "Correlativo (Automático)",

        };
    },

    computed: {
        readonly() {
            return ["delete", "show"].includes(this.action);
        },
        clearable() {
            return ["create", "edit"].includes(this.action);
        },

        ...mapState({
            CodigoEstablecimiento: (state) =>
                state.system.config.CodigoEstablecimiento,
        }),
    },

    methods: {
        onTransferFuas(fuas) {
            fuas.forEach((element) => {
                if (!this.form.Fuas.some((item) => item.id === element.id)) {
                    this.form.Fuas.push(element);
                }
            });
        },

        onDeleteFuas(fuas) {
            const deleteIds = fuas.map((fua) => fua.id);
            this.form.Fuas = this.form.Fuas.filter(
                (item) => !deleteIds.includes(item.id)
            );
            this.$refs.SelectFuas.addItems(fuas);
        },

        async open({ action, item }) {
            this.form.clear();
            this.form.reset();
            this.dialog = true;
            this.action = action;

            if (!this.loadedMeta) this.getMeta();

            if (action != "create") {
                const foundItem = await this.getItem(item.IdPaquete)
                if(foundItem) {
                    this.form.fill(foundItem);
                }
            }

            this.$nextTick(() => {
                this.$refs.SelectFuas.filterReset();
            });
        },

        close() {
            this.form.clear();
            this.form.reset();
            this.item = null;
            this.dialog = false;
        },

        async getMeta() {
            try {
                this.loadingMeta = true;
                const params = {
                    service: "getMetaPaqueteForm",
                };
                const { data } = await axios.get(`/sis/common`, { params });
                this.meta = data;
                this.loadedMeta = true;
            } catch (error) {
                console.error(error.message);
                this.$toast("error", "Error al obtener los datos meta");
            } finally {
                this.loadingMeta = false;
            }
        },

        async getItem(id) {
            var item = null
            try {
                this.loading = true;
                const { data } = await axios.get(`${this.apiResource}/${id}`);
                item = data.data;
            } catch (error) {
                this.$toast("error", "Error al otener los datos del paquete");
            } finally {
                this.loading = false;
            }
            return item;
        },

        async onSubmit() {
            try {
                this.saving = true;
                this.form.clear();

                const method =
                    this.action == "edit"
                        ? "PUT"
                        : this.action == "delete"
                        ? "DELETE"
                        : "POST";
                const url =
                    method == "POST"
                        ? `${this.apiResource}`
                        : `${this.apiResource}/${this.form.IdPaquete}`;
                const { data } = await this.form.submit(method, url);
                // return
                if (this.action == "create") {
                    this.$toast("success", "Paquete generado!");
                    this.$emit("submited", {
                        action: this.action,
                        item: data.data,
                    });
                } else if (this.action == "edit") {
                    this.$toast("success", "Paquete actualizado!");
                    this.$emit("submited", {
                        action: this.action,
                        item: data.data,
                    });
                } else if (this.action == "delete") {
                    this.$toast("info", "Paquete eliminado!");
                    this.$emit("submited", {
                        action: this.action,
                        item: data.data,
                    });
                }
                this.close();
            } catch (error) {
                if (this.form.errors.has("NoTieneConsumos"))
                    this.$toast(
                        "error",
                        "No tiene consumos registrados (Medicamentos, Insumos, Procedimientos)"
                    );

                if (error.response && error.response.status == 422) {
                    if (this.form.errors.has("autogenerado"))
                        this.$toast(
                            "error",
                            this.form.errors.get("autogenerado")
                        );
                } else {
                    this.$toast("error", error.message);
                }
            } finally {
                this.saving = false;
            }
        },
    },
};
</script>
