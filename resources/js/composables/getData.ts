export async function tickerData(base: string) {
    const data = await fetch(`https://api.frankfurter.dev/v2/rates?base=${base}&providers=ecb`)
    return await data.json()
}

