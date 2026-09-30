<div class="card-body">
    <button id="tam-user" name="tam-user" class="btn btn-primary mb-2 ">Tambah Baru</button>
    <form id="traspcb">
        <div class="table-responsive text-nowrap" style="height:calc(100vh - 397px);">
            <table class="table table-border table-hover table-sm" id="tabel1">
                <thead class="table-secondary sticky-top zindex-2">
                    <tr>
                        <th>User</th>
                        <th>Status </th>
                        <th>Level</th>

                    </tr>
                </thead>
                <tbody>
                    @forelse ($settings as $data1)
                        <tr class="klikuser" id="{{ $data1->id }}">
                            <td>{{ $data1->name }} </td>
                            <td>{{ $data1->status }}</td>
                            <td>{{ $data1->Nama_level }}</td>
                        </tr>
                    @empty
                        <div class="alert alert-danger">
                            Data Blog belum Tersedia.
                        </div>
                    @endforelse

                </tbody>
            </table>
        </div>
    </form>
</div>

</body>

</html>

@include('Setting.UserModall')

<script>
    // $('#tabel1').DataTable({
    //     "paging": false,
    //     "lengthChange": true,
    //     "searching": true,
    //     "ordering": true,
    //     "info": false,
    //     "autoWidth": true,
    //     "responsive": true,
    // });

    $(".klikuser").on('click', function(e) {
        var id = $(this).attr('id');
        edituser(id);
    });
</script>
