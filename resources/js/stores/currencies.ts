import {defineStore} from "pinia";
import {usePage} from "@inertiajs/vue3";
import {ref} from "vue";

const page = usePage()

export const useCurrenciesStore = defineStore('currencies', () => {

    const base = ref(page.props.auth.user.currency_id)
    const quote = ref(13)

    return {base, quote}
})
