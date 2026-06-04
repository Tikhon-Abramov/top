//Загрузка файла со статистикой мо по региону
//Загрузка файла со статистикой по региону
document.getElementById('download_detail').addEventListener('click', () => {
    const selectedRegion = regionsSelect.value;
    const date = datesSelect.value;
    let url = `./download_api/download_region_detail.php?user=${userKey}`;
    if (selectedRegion) {
        url += `&region=${selectedRegion}&date=${date}`;
    }
    fetch(url)
        .then(response => {
            const contentDisposition = response.headers.get('Content-Disposition');
            let fileName = 'file.xlsx';
            if (contentDisposition) {
                const fileNameMatch = contentDisposition.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/);
                if (fileNameMatch && fileNameMatch[1]) {
                    fileName = decodeURIComponent(escape(fileNameMatch[1].replace(/['"]/g, '')));
                }
            }
            response.blob().then(blob => {
                // console.log(blob);
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.setAttribute('download', fileName);
                link.style.display = 'none';
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                URL.revokeObjectURL(url);
            });
        })
        .catch(error => {
            console.log('Error:', error);
        });
});