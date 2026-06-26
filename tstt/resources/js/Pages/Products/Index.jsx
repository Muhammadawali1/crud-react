    import { Link, router, usePage } from '@inertiajs/react'

export default function Index({ products }) {
    const { flash } = usePage().props

    function handleDelete(id) {
        if (!confirm('Yakin ingin menghapus produk ini?')) return
        router.delete(`/products/${id}`)
    }

    return (
        <div style={{ maxWidth: 800, margin: '40px auto', padding: '0 16px' }}>
            <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: 24 }}>
                <h1 style={{ fontSize: 24, fontWeight: 600 }}>Daftar Produk</h1>
                <Link href="/products/create"
                    style={{ background: '#4f46e5', color: '#fff', padding: '8px 16px', borderRadius: 8, textDecoration: 'none' }}>
                    + Tambah Produk
                </Link>
            </div>

            {flash?.success && (
                <div style={{ background: '#d1fae5', color: '#065f46', padding: '10px 16px', borderRadius: 8, marginBottom: 16 }}>
                    {flash.success}
                </div>
            )}

            <table style={{ width: '100%', borderCollapse: 'collapse' }}>
                <thead>
                    <tr style={{ background: '#f3f4f6' }}>
                        <th style={th}>Nama</th>
                        <th style={th}>Harga</th>
                        <th style={th}>Stok</th>
                        <th style={th}>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    {products.map(p => (
                        <tr key={p.id} style={{ borderBottom: '1px solid #e5e7eb' }}>
                            <td style={td}>{p.name}</td>
                            <td style={td}>Rp {Number(p.price).toLocaleString('id-ID')}</td>
                            <td style={td}>{p.stock}</td>
                            <td style={td}>
                                <Link href={`/products/${p.id}/edit`}
                                    style={{ color: '#4f46e5', marginRight: 12 }}>Edit</Link>
                                <button onClick={() => handleDelete(p.id)}
                                    style={{ color: '#dc2626', background: 'none', border: 'none', cursor: 'pointer' }}>
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    ))}
                    {products.length === 0 && (
                        <tr><td colSpan={4} style={{ ...td, textAlign: 'center', color: '#9ca3af' }}>Belum ada produk.</td></tr>
                    )}
                </tbody>
            </table>
        </div>
    )
}

const th = { padding: '10px 16px', textAlign: 'left', fontWeight: 600 }
const td = { padding: '10px 16px' }

