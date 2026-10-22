import Alpine from 'alpinejs'
window.Alpine = Alpine
Alpine.start()

import { toPng } from 'html-to-image'

// Foto sebuah elemen jadi PNG, lalu unduh
window.eksporGambar = async function (elemen, namaFile) {
    const dataUrl = await toPng(elemen, {
        pixelRatio: 2,              // 2x supaya tajam
        backgroundColor: '#ffffff',
    })

    const a = document.createElement('a')
    a.href = dataUrl
    a.download = namaFile
    a.click()
}