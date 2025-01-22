<template>
    <CResourceForm dialogWidth="40rem" :title="title" :icon="icon" :loading="loading" :saving="saving"
        :showReqMssg="false" :dialog="dialog" :action="action" @click-close="closeForm()" @click-submit="submit">

        <template #title.prepend>
            <span >
                <v-icon left> {{ icon }} </v-icon> {{ title }}
            </span>
        </template>
        <template v-slot:body>
            <v-row>
                <v-col cols="12" sm="6" md="6">
                    <v-text-field v-model="form.name" label="Nombre" outlined dense clearable required hide-details="auto"
                        :error-messages="form.errors.get('name')"></v-text-field>
                </v-col>
                <v-col cols="12" sm="6" md="6">
                    <v-text-field v-model="form.abilities" label="Habilidades" outlined clearable dense hide-details="auto"
                        required></v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-autocomplete v-model="form.user_id" :items="empleados" outlined clearable dense label="Usuario" hide-details="auto"
                        :error-messages="form.errors.get('user_id')" required></v-autocomplete>
                </v-col>
                <v-col cols="12" v-if="!isNull(form.token)">
                    <v-text-field ref="textField" v-model="form.token" readonly
                                  outlined dense label="Token" color="#84ec88"
                    ></v-text-field>
                    <v-btn @click="copyToken" small color="success" outlined>
                        <v-icon left small>mdi-content-copy</v-icon>
                        Copiar</v-btn>
                </v-col>
            </v-row>
        </template>
    </CResourceForm>
</template>
<script>
import { mapActions, mapGetters } from "vuex";
export default {
    data: () => ({
        loading: false,
        icon: "mdi-key",
        title: "REGISTRO DE TOKENS",
        saving: false,
        dialog: false,
        action: "create",
        apiResource: "/supervisor/tokens",
        form: new Form({
            name: null,
            abilities: null,
            user_id: null,
            token: null,
        }),
    }),
    mounted() {
        this.fetchEmpleados();
    },
    computed: {
        ...mapGetters({
            empleados: "GET_EMPLEADOS",
        }),
    },
    methods: {
        ...mapActions({
            fetchEmpleados: "FETCH_EMPLEADOS",
        }),
        openForm() {
            this.dialog = true;
        },
        closeForm() {
            this.form.clear();
            this.form.reset();
            this.dialog = false;
        },
        submit() {
            this.saving = true;
            this.form
                .post(this.apiResource)
                .then(({ data }) => {
                    this.form.token = data.plainTextToken;
                    this.$emit("refresh");
                })
                .catch((error) => {
                    this.$store.dispatch("showError", error);
                })
                .finally(() => {
                    this.saving = false;
                });
        },
        copyToken() {
            const inputField = this.$refs.textField.$el.querySelector("input"); // Seleccionar el input de Vuetify
            inputField.select(); // Seleccionar el texto del campo
            const success = document.execCommand("copy"); // Intentar copiar al portapapeles

            if (success) {
                this.$store.dispatch("SHOW_SUCCESS", "¡Token copiado al portapapeles!");
            } else {
                this.$store.dispatch("SHOW_ERROR", "No se pudo copiar el token. Intenta de nuevo.");
            }
        },
    },
};
</script>
<style scoped>
</style>
