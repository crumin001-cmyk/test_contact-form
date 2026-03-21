@extends('layouts.authapp')


@section('css')
<link rel="stylesheet" href="{{asset('css/admin.css')}}">
@endsection

@section('header')
@if(Auth::check())
<form action="/logout" method="post">
    @csrf
    <button type="submit" class="logout">Logout</button>
</form>
@endif
@endsection

@section('content')
<h1 class="page-title">Admin</h1>
<div class="contains">
    <form action="/admin/search" method="get">
        @csrf
        <div class="search-form">
            <div class="name-email">
                <input name="name_email_filter" type="text" class="name_email_filter" placeholder="名前やメールアドレスを入力してください">
            </div>

            <div class="gender">
                <select name="gender_dropdown" class="gender_dropdown">
                    <option selected disabled>性別</option>
                    <option value="0">全て</option>
                    <option value="1">男性</option>
                    <option value="2">女性</option>
                    <option value="3">その他</option>
                </select>
            </div>
            <div class="category_id">
                <select name="category_dropdown" class="category_dropdown">
                    <option disabled selected>お問い合わせ種類</option>
                    <option value="1">商品のお届けについて</option>
                    <option value="2">商品の交換について</option>
                    <option value="3">商品トラブル</option>
                    <option value="4">ショップへのお問い合わせ</option>
                    <option value="5">その他</option>
                </select>
            </div>
            <div class="date-button-wrapper">
                <input type="date" name="date_calendar" class="date_calendar">
                <div class="reset">
                    <button type="submit" class="search-btn">検索</button>
                    <a href="/admin" class="reset-link">リセット</a>
                </div>
            </div>
        </div>
    </form>
    <div class="contacts-table">
        <div class="above-table"> 
        <form action="/admin/csv-download" method="get">
            @csrf
            <button type="submit" class="export">エクスポート</button> 
        </form>
        <div class="pagination">
            <ul class="pagination-list" style="display:flex; gap:5px; list-style:none; padding:0;">
                {{-- ＜ボタン --}}
                <li>
                    <a href="{{ $contacts->previousPageUrl() ?? '#' }}" class="{{ $contacts->currentPage() == 1 ? 'disabled' : '' }}">
                        &lt;
                    </a>
                </li>
                {{-- ページ番号 1〜5 --}}
                @for ($i = 1; $i <= min($contacts->lastPage(), 5); $i++)
                <li>
                    <a href="{{ $contacts->url($i) }}"
                      class="{{ $contacts->currentPage() == $i ? 'current' : '' }}">
                      {{ $i }}
                    </a>
                </li>
            @endfor
            
            {{-- ＞ボタン --}}
            <li>
                <a href="{{ $contacts->nextPageUrl() ?? '#' }}" class="{{ $contacts->currentPage() == $contacts->lastPage() ? 'disabled' : '' }}">
                    &gt;
                </a>
            </li>
        </ul>
    </div>

</div>
        <table class="contacts-database" cellspacing="0">
            <tr>
                <th class="column-name">お名前</th>
                <th class="column-name">性別</th>
                <th class="column-name">メールアドレス</th>
                <th class="column-name">お問い合わせの種類</th>
                <th class="column-name"></th>
                <th class="column-name"></th>
            </tr>
            @foreach($contacts as $contact)
            <tr>
                <td class="name_get{{$contact['id']}} name_get">{{$contact['last_name']}}{{$contact['first_name']}}</td>
                <td class="gender_get{{$contact['id']}} gender_get">{{$contact->gender == 1 ? '男性' : ($contact->gender == 2 ? '女性' : 'その他')}}</td>
                <td class="email_get{{$contact['id']}} email_get">{{$contact['email']}}</td>
                <td class="category_get{{$contact['id']}} category_get">{{$contact->category->getCategory()}}</td>
                <td class="created_get{{$contact['id']}} created_get"><input type="hidden" value="{{$contact['created_at']}}"></td>
                <td class="detail_get">
                    <div class="detail-view" id="{{$contact['id']}}">
                        詳細
                    </div>
                <div class="hidden-column">
                    <p class="tel_get{{$contact['id']}}">{{$contact['tel']}}</p>
                    <p class="address_get{{$contact['id']}}">{{$contact['address']}}</p>
                    <p class="building_get{{$contact['id']}}">{{$contact['building']}}</p>
                    <p class="detail_get{{$contact['id']}}">{{$contact['detail']}}</p>
                </div>
            </td>
            </tr>    
        @endforeach
        </table>
        <!-- 以下モーダル -->
        <div class="modal" id="modal">
            <div class="close-button">
                ×
            </div>
            <table class="modal-table">
                <tr>
                    <th class="modal-title">お名前</th>
                    <td class="full-name-modal modal-cell"></td>
                </tr>
                <tr>
                    <th class="modal-title">性別</th>
                    <td class="gender-modal modal-cell"></td>
                </tr>
                <tr>
                    <th class="modal-title">メールアドレス</th>
                    <td class="email-modal modal-cell"></td>
                </tr>
                <tr>
                    <th class="modal-title">電話番号</th>
                    <td class="tel-modal modal-cell"></td>
                </tr>
                <tr>
                    <th class="modal-title">住所</th>
                    <td class="address-modal modal-cell"></td>
                </tr>
                <tr>
                    <th class="modal-title">建物名</th>
                    <td class="building-modal modal-cell"></td>
                </tr>
                <tr>
                    <th class="modal-title">お問い合わせの種類</th>
                    <td class="category-modal modal-cell"></td>
                </tr>
                <tr>
                    <th class="modal-title detail-title">お問い合わせ内容</th>
                    <td class="detail-modal modal-cell"><textarea class="detail-text-modal"></textarea></td>
                </tr>
            </table>
            <div class="delete">
                <form action="/admin/delete" method="post">
                    @csrf
                    <input name="id" type="hidden" value="" class="delete-id">
                    <button class="delete-button" type="submit">削除</button>
                </form>
            </div>
        </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('modal');
    const closeBtn = modal.querySelector('.close-button');
    const detailBtns = document.querySelectorAll('.detail-view');

    detailBtns.forEach(btn => {
    btn.addEventListener('click', function() {
        const row = btn.closest('tr');
        const id = btn.id;

        const hidden = row.querySelector('.hidden-column');

        modal.querySelector('.full-name-modal').textContent =
            row.querySelector('.name_get' + id).textContent;

        modal.querySelector('.gender-modal').textContent =
            row.querySelector('.gender_get' + id).textContent;

        modal.querySelector('.email-modal').textContent =
            row.querySelector('.email_get' + id).textContent;

        modal.querySelector('.tel-modal').textContent =
            hidden.querySelector('.tel_get' + id).textContent;

        modal.querySelector('.address-modal').textContent =
            hidden.querySelector('.address_get' + id).textContent;

        modal.querySelector('.building-modal').textContent =
            hidden.querySelector('.building_get' + id).textContent;

        modal.querySelector('.detail-text-modal').textContent =
            hidden.querySelector('.detail_get' + id).textContent;

        modal.style.display = 'block';
    });
});

    closeBtn.addEventListener('click', function() {
        modal.style.display = 'none';
    });

    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            modal.style.display = 'none';
        }
    });
});
</script>
@endsection