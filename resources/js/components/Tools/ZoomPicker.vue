<template>
    <v-card flat tile>
        <v-card-text>
            ZOOM: {{zoom}}%
            <v-card tile flat cols="12"  class="text-center">
                <v-icon @click="onClick('-')" color="info">mdi-minus</v-icon>
                <v-icon
                    v-for="option in options"
                    :key="option"
                    @click="onClick(option)"
                    :color="option==zoom? 'blue': 'grey lighten-2'"
                >mdi-circle</v-icon>
                <v-icon @click="onClick('+')" color="info">mdi-plus</v-icon>
            </v-card>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex';

export default {
    data() {
        return {
            options: [80, 90, 100, 110, 120],
        }
    },

    computed: {
        ...mapState({
            _zoom: state => state.config.zoom,
        }),

        zoom: {
            get() {
                return this._zoom;
            },
            set(val) {
                this.$store.commit('SET_ZOOM', val);
            },
        },
    },

    methods: {
        onClick(value) {
            if(value==='-'){
                if(this.zoom-10 >= 80) this.zoom -= 10
            }else if( value==='+' ){
                if(this.zoom+10 <= 120) this.zoom += 10
            }else {
                this.zoom = value
            }
        }
    }
}
</script>

<style>

</style>
