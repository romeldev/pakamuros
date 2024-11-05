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
                    <input ref="textField" v-model="form.token" type="text" id="inpToken" />
                    <v-btn @click="copyToken" x-small color="success" outlined class="ml-4">
                        <v-icon left>mdi-content-copy</v-icon>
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
        copyToken(event) {
            this.$refs.textField.select();
            document.execCommand("copy");
            document.addEventListener("copy", (event) => {
                if (event.clipboardData.getData("text") === this.textFieldContent) {
                    this.$store.dispatch("SHOW_SUCCESS", "COPIADO AL PORTAPAPELES");
                } else {
                    // Mostrar mensaje de error
                }
            });
        },
    },
};
</script>
<style scoped>
#inpToken {
    width: 35rem;
    padding: 0.3rem;
    border: 1px solid #ccc;
    border-radius: 0.25rem;
    /**set color green */
    border-color: #4caf50;
    /* set background green */
    background-color: #84ec88;
}
</style>
