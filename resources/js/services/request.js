export async function postFormData(url, values) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const payload = new URLSearchParams(values);
    const response = await fetch(url, {
        method: 'POST',
        headers: {
            Accept: 'application/json',
            'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: payload.toString(),
    });

    if (!response.ok) throw new Error('Data tidak dapat dimuat. Silakan coba kembali.');
    return response.json();
}