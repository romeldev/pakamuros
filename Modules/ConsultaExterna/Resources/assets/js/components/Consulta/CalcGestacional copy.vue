<template>
    <v-dialog v-model="isOpen" width="30rem">
        <v-card>
            <v-card-text>
                <v-text-field v-model="form.date" label="F. Ultima Regla" type="date" single-line counter :max="$moment().format('YYYY-MM-DD')" required></v-text-field>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data: () => ({
        isOpen: false,
        resolve: null,
        reject: null,
        form: new Form({
            date: null,
        }),
    }),
    methods: {
        clear() {
            this.form.reset();
            this.form.clear();
        },
        open() {
            this.isOpen = true
            return new Promise((resolve, reject) => {
                this.resolve = resolve
                this.reject = reject
            })
        },
        close() {
            this.isOpen = false
            this.reject()
            this.clear()
        },
        submit() {
            this.resolve(this.form.data())
            this.clear()
            this.isOpen = false
        }
    }

}
</script>

<style></style>
