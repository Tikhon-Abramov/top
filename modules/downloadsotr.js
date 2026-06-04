function downloadExcel() {
    const downloadButton = document.getElementById('sotrudniki_download');
    const inn = downloadButton.getAttribute('data-inn');

    if (inn) {
        const url = `sotrudniki_download.php?inn=${inn}&user=${userKey}`;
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
    }
}

