<label>{{ ['income' => 'Who earned this?', 'expense' => 'Who was this for?', 'saving' => 'Who saved this?'][$type] }}
    <select name="member_id" @required($type === 'income')>
        @if ($type !== 'income')
            <option value="">Family (shared)</option>
        @endif
        @foreach ($members as $member)
            <option value="{{ $member->id }}" @selected(old('member_id', $selected) == $member->id)>{{ $member->name }}</option>
        @endforeach
    </select>
</label>
