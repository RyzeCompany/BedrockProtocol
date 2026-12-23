<?php
declare(strict_types=1);

namespace pocketmine\network\mcpe\protocol;

use pmmp\encoding\ByteBufferReader;
use pmmp\encoding\ByteBufferWriter;
use pocketmine\network\mcpe\protocol\serializer\CommonTypes;
use pocketmine\network\mcpe\protocol\types\ChatFormatting;
use pocketmine\network\mcpe\protocol\types\SignedChat;

final class ChatPacket extends DataPacket implements ClientboundPacket, ServerboundPacket{
	public const NETWORK_ID = ProtocolInfo::CHAT_PACKET;

	public SignedChat $signedChat;
	public ?string $roomId = null;
	public ?ChatFormatting $formatting = null;

	protected function decodePayload(ByteBufferReader $in, int $protocolId) : void{
		$this->signedChat = SignedChat::read($in);
		$this->roomId = CommonTypes::readOptional($in, static fn(ByteBufferReader $in) => CommonTypes::getString($in));
		if($this->roomId !== null && strlen($this->roomId) > 128){
			throw new PacketDecodeException("Invalid roomId");
		}
		$this->formatting = CommonTypes::readOptional($in, static fn(ByteBufferReader $in) => ChatFormatting::read($in));
	}

	protected function encodePayload(ByteBufferWriter $out, int $protocolId) : void{
		$this->signedChat->write($out);
		if($this->roomId !== null && strlen($this->roomId) > 128){
			throw new \InvalidArgumentException("Invalid roomId");
		}
		CommonTypes::writeOptional($out, $this->roomId, static fn(ByteBufferWriter $out, string $v) => CommonTypes::putString($out, $v));
		CommonTypes::writeOptional($out, $this->formatting, static fn(ByteBufferWriter $out, ChatFormatting $v) => $v->write($out));
	}

	public function handle(PacketHandlerInterface $handler) : bool{
		return $handler->handleChat($this);
	}
}
