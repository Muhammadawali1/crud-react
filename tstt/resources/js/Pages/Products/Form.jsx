import { useForm } from '@inertiajs/react'
import { Link } from '@inertiajs/react'

export default function Form({ product }) {
    const isEdit = !!product

    const { data, setData, post, put, processing, errors } = useForm({
        name:  product?.name  ?? '',
        price: product?.price ?? '',
        stock: product?.stock ?? '',
    })

    function handleSubmit(e) {
        e.preventDefault()
        if (isEdit) {
            put(`/products/${product.id}`)
        } else {
            post('/products')
        }
    }

    return (
        <div style={{ maxWidth: 480, margin: '40px auto', padding: '0 16px' }}>
            <h1 style={{ fontSize: 24, fontWeight: 600, marginBottom: 24 }}>
                {isEdit ? 'Edit Produk' : 'Tambah Produk'}
            </h1>

            <form onSubmit={handleSubmit}>
                <Field label="Nama Produk" error={errors.name}>
                    <input value={data.name} onChange={e => setData('name', e.target.value)}
                        style={input} placeholder="Nama produk" />
                </Field>

                <Field label="Harga (Rp)" error={errors.price}>
                    <input type="number" value={data.price} onChange={e => setData('price', e.target.value)}
                        style={input} placeholder="Contoh: 50000" min="0" />
                </Field>

                <Field label="Stok" error={errors.stock}>
                    <input type="number" value={data.stock} onChange={e => setData('stock', e.target.value)}
                        style={input} placeholder="Jumlah stok" min="0" />
                </Field>

                <div style={{ display: 'flex', gap: 12, marginTop: 24 }}>
                    <button type="submit" disabled={processing}
                        style={{ background: '#4f46e5', color: '#fff', padding: '10px 24px', borderRadius: 8, border: 'none', cursor: 'pointer' }}>
                        {processing ? 'Menyimpan...' : 'Simpan'}
                    </button>
                    <Link href="/products"
                        style={{ padding: '10px 24px', borderRadius: 8, border: '1px solid #d1d5db', textDecoration: 'none', color: '#374151' }}>
                        Batal
                    </Link>
                </div>
            </form>
        </div>
    )
}

function Field({ label, error, children }) {
    return (
        <div style={{ marginBottom: 16 }}>
            <label style={{ display: 'block', fontWeight: 500, marginBottom: 6 }}>{label}</label>
            {children}
            {error && <p style={{ color: '#dc2626', fontSize: 13, marginTop: 4 }}>{error}</p>}
        </div>
    )
}

const input = {
    width: '100%', padding: '8px 12px', borderRadius: 8,
    border: '1px solid #d1d5db', fontSize: 15, boxSizing: 'border-box'
}