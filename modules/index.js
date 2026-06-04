//Форматирование даты
function reformatDate(dateString) {
    const parts = dateString.split('-');
    return `${parts[2]}.${parts[1]}.${parts[0]}`;
}
//форматирование расширенной даты
function formatDate2(inputDate) {
    const dateObj = new Date(inputDate);
    const day = String(dateObj.getDate()).padStart(2, '0');
    const month = String(dateObj.getMonth() + 1).padStart(2, '0');
    const year = dateObj.getFullYear();
    const hours = String(dateObj.getHours()).padStart(2, '0');
    const minutes = String(dateObj.getMinutes()).padStart(2, '0');

    return `${day}.${month}.${year} ${hours}:${minutes}`;
}
//Преобразование даты из формата yyyy-mm-dd в dd.mm.yyyy
function formatDate(date) {
    if (date) {
        //переписано для datetime
        const parsedDate = new Date(date);
        const day = String(parsedDate.getDate()).padStart(2, '0');
        const month = String(parsedDate.getMonth() + 1).padStart(2, '0');
        const year = parsedDate.getFullYear();
        return `${day}.${month}.${year}`;

    }
    return '';
}
//Преобразование адреса
function normalizeAddress(address) {
    let addressParts = address.split(',');

    // Удаляем пустые значения из массива
    addressParts = addressParts.filter(part => part.trim() !== '');

    const normalizedAddress = addressParts.map(part => {
        part = part.trim().toLowerCase();

        // Слова, которые должны быть написаны в верхнем регистре
        const upperCaseWords = ['россия', 'респ'];
        if (upperCaseWords.includes(part)) return part.toUpperCase();

        // Слова, которые должны начинаться с заглавной буквы
        return part.charAt(0).toUpperCase() + part.slice(1);
    }).join(', ');

    return normalizedAddress;
}
//Форматирование даты
function reformatDate(dateString) {
    const parts = dateString.split('-');
    return `${parts[2]}.${parts[1]}.${parts[0]}`;
}
//форматирование расширенной даты
function formatDate2(inputDate) {
    const dateObj = new Date(inputDate);
    const day = String(dateObj.getDate()).padStart(2, '0');
    const month = String(dateObj.getMonth() + 1).padStart(2, '0');
    const year = dateObj.getFullYear();
    const hours = String(dateObj.getHours()).padStart(2, '0');
    const minutes = String(dateObj.getMinutes()).padStart(2, '0');

    return `${day}.${month}.${year} ${hours}:${minutes}`;
}
//Преобразование даты из формата yyyy-mm-dd в dd.mm.yyyy
function formatDate(date) {
    if (date) {

        //const dateView = date;
        //const parts = date.split('-');
        //console.log('Дата получаемая: ', dateView);
        //console.log('Дата части: ', parts);

        //переписано для datetime
        const parsedDate = new Date(date);
        const day = String(parsedDate.getDate()).padStart(2, '0');
        const month = String(parsedDate.getMonth() + 1).padStart(2, '0');
        const year = parsedDate.getFullYear();
        return `${day}.${month}.${year}`;

    }
    return '';
}

function arabicToRoman(num) {
    if (num <= 0 || num > 3999) return num; // Римские цифры представляют числа от 1 до 3999

    const romanNumerals = [
        ['I', 'IV', 'V', 'IX'],
        ['X', 'XL', 'L', 'XC'],
        ['C', 'CD', 'D', 'CM'],
        ['M']
    ];

    const digits = num.toString().split('').reverse();
    let roman = '';

    for (let i = 0; i < digits.length; i++) {
        const n = parseInt(digits[i]);
        if (n === 0) continue;
        if (n <= 3) roman = romanNumerals[i][0].repeat(n) + roman;
        else if (n === 4) roman = romanNumerals[i][1] + roman;
        else if (n <= 8) roman = romanNumerals[i][2] + romanNumerals[i][0].repeat(n - 5) + roman;
        else roman = romanNumerals[i][3] + roman;
    }

    return roman;
}
