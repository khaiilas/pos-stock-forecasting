<!-- Modal Konfirmasi Hapus -->
<div class="modal fade" id="confirmationDelete-{{ $item->id }}" tabindex="-1" 
     aria-labelledby="confirmationDeleteLabel-{{ $item->id }}" aria-hidden="true">
  <div class="modal-dialog">
    <form action="{{ route('stokbarang.destroy', $item->id) }}" method="POST">
        @csrf
        @method('DELETE')
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title fs-5" 
                id="confirmationDeleteLabel">Konfirmasi Hapus</h1>
                <button type="button" class="btn btn-default" 
                data-dismiss="modal" aria-label="Close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="modal-body">
                <span>Apakah anda yakin akan menghapus data ini?</span>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                <button type="submit" class="btn btn-outline-danger">Ya, hapus!</button>
            </div>
        </div>
    </form>
  </div>
</div>
