document.getElementById('download_excel').addEventListener('click', async () => {
    try {
        const selectedRegion = regionsSelect.value?.trim();
        const hasRealRegion = selectedRegion && selectedRegion !== 'Выбор региона';
        const period = quartalsSelect.value;

        let url = `./download_api/download.php?user=${encodeURIComponent(userKey)}&period=${encodeURIComponent(period)}`;
        if (hasRealRegion) {
            url += `&region=${encodeURIComponent(selectedRegion)}`;
        }

        const response = await fetch(url);

        const contentType = response.headers.get('Content-Type') || '';
        const contentDisposition = response.headers.get('Content-Disposition');

        if (!response.ok) {
            let errorMessage = `Ошибка сервера: ${response.status}`;

            if (contentType.includes('application/json')) {
                const errorData = await response.json();
                errorMessage = errorData.message || errorMessage;
            } else {
                const errorText = await response.text();
                if (errorText) errorMessage = errorText;
            }

            throw new Error(errorMessage);
        }

        let fileName = 'file.xlsx';
        if (contentDisposition) {
            const fileNameMatch = contentDisposition.match(/filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/);
            if (fileNameMatch && fileNameMatch[1]) {
                fileName = fileNameMatch[1].replace(/['"]/g, '');
            }
        }

        const blob = await response.blob();
        const blobUrl = URL.createObjectURL(blob);

        const link = document.createElement('a');
        link.href = blobUrl;
        link.setAttribute('download', fileName);
        link.style.display = 'none';
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);

        URL.revokeObjectURL(blobUrl);

    } catch (error) {
        console.error('Ошибка скачивания:', error);
        alert(error.message);
    }
});